<?php

require_once __DIR__ . "/BatchModel.php";

class EnrollmentModel extends BatchModel
{
    public function getStudents()
    {
        $sql = "SELECT id, full_name, username
                FROM users
                WHERE role = 'student' AND is_active = 1
                ORDER BY full_name, username";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // The filter includes old batches. Only active choices appear in the form.
    public function getBatches()
    {
        $sql = "SELECT batches.id, batches.name, batches.monthly_fee,
                       batches.status, courses.name AS course_name,
                       courses.is_active AS course_active, users.is_active AS teacher_active
                FROM batches
                JOIN courses ON batches.course_id = courses.id
                JOIN users ON batches.teacher_id = users.id
                ORDER BY batches.name";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getEnrollments()
    {
        $sql = "SELECT enrollments.id, student_id, batch_id, start_month, end_month,
                       agreed_monthly_fee, users.full_name, users.username,
                       batches.name AS batch_name, courses.name AS course_name
                FROM enrollments
                JOIN users ON student_id = users.id
                JOIN batches ON batch_id = batches.id
                JOIN courses ON batches.course_id = courses.id
                ORDER BY enrollments.id DESC";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lock the batch during a save so two admins cannot take the last seat.
    public function beginSave()
    {
        $this->conn->begin_transaction();
    }

    public function commitSave()
    {
        $this->conn->commit();
    }

    public function cancelSave()
    {
        $this->conn->rollback();
    }

    public function getEnrollmentById($id)
    {
        $sql = "SELECT student_id, batch_id, start_month, end_month
                FROM enrollments WHERE id = ? FOR UPDATE";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $enrollment = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $enrollment;
    }

    // A null start checks for any history before removing or moving the whole enrollment.
    public function hasRecordsOutsideDates($id, $start, $end)
    {
        $sql = "SELECT billing_month AS record_date
                FROM payments WHERE enrollment_id = ?
                UNION ALL
                SELECT class_date FROM attendance WHERE enrollment_id = ?
                UNION ALL
                SELECT exams.exam_date
                FROM enrollments
                JOIN exams ON exams.batch_id = enrollments.batch_id
                JOIN marks ON marks.exam_id = exams.id
                          AND marks.student_id = enrollments.student_id
                WHERE enrollments.id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iii", $id, $id, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        while ($row = $result->fetch_assoc()) {
            // Compare months so a class on the last day still counts.
            $month = substr($row["record_date"], 0, 7) . "-01";

            if ($start === null || $month < $start || ($end !== null && $month > $end)) {
                return true;
            }
        }

        return false;
    }

    public function getActiveBatch($batchId)
    {
        $sql = "SELECT batches.monthly_fee, batches.capacity
                FROM batches
                JOIN courses ON courses.id = batches.course_id
                JOIN users ON batches.teacher_id = users.id
                WHERE users.is_active = 1 AND users.role = 'teacher'
                AND batches.id = ? AND batches.status = 'active'
                AND courses.is_active = 1 FOR UPDATE";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $batchId);
        $stmt->execute();
        $batch = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $batch;
    }

    public function isActiveStudent($id)
    {
        $sql = "SELECT id FROM users
                WHERE id = ? AND role = 'student' AND is_active = 1 FOR UPDATE";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $student !== null;
    }

    public function enrollmentExists($studentId, $batchId)
    {
        $sql = "SELECT id FROM enrollments WHERE student_id = ? AND batch_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $studentId, $batchId);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function createEnrollment($studentId, $batchId, $start, $end, $fee)
    {
        $sql = "INSERT INTO enrollments
                (student_id, batch_id, start_month, end_month, agreed_monthly_fee)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisss", $studentId, $batchId, $start, $end, $fee);
        $stmt->execute();
        $stmt->close();
    }

    public function moveEnrollment($id, $batchId, $fee)
    {
        $sql = "UPDATE enrollments SET batch_id = ?, agreed_monthly_fee = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isi", $batchId, $fee, $id);
        $stmt->execute();
        $stmt->close();
    }

    public function cancelEnrollment($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM enrollments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    // Edit, end and re-enroll only change dates. The agreed fee stays fixed.
    public function updateDates($id, $start, $end)
    {
        $sql = "UPDATE enrollments SET start_month = ?, end_month = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $start, $end, $id);
        $stmt->execute();
        $stmt->close();
    }
}
