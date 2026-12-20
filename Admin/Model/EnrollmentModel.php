<?php

require_once __DIR__ . "/../../Model/db.php";

class EnrollmentModel extends Database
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
                       courses.is_active AS course_active
                FROM batches
                JOIN courses ON batches.course_id = courses.id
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

    // A date change must still cover the student's existing records.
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

            if ($month < $start || ($end !== null && $month > $end)) {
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
                WHERE batches.id = ? AND batches.status = 'active'
                AND courses.is_active = 1 FOR UPDATE";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $batchId);
        $stmt->execute();
        $batch = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $batch;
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

    public function hasSpace($batchId, $id, $start, $end, $capacity)
    {
        if ($capacity === null) {
            return true;
        }

        // Ignore the row being edited. Only overlapping months use a seat.
        $sql = "SELECT start_month, end_month FROM enrollments
                WHERE batch_id = ? AND id <> ?
                AND (end_month IS NULL OR end_month >= ?)
                AND (? IS NULL OR start_month <= ?)
                ORDER BY start_month";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisss", $batchId, $id, $start, $end, $end);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        // At each new start, release seats that ended in earlier months.
        $seats = [];
        while ($row = $result->fetch_assoc()) {
            foreach ($seats as $key => $lastMonth) {
                if ($lastMonth !== null && $lastMonth < $row["start_month"]) {
                    unset($seats[$key]);
                }
            }

            $seats[] = $row["end_month"];
            if (count($seats) >= $capacity) {
                return false;
            }
        }

        return true;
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
