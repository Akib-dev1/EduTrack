<?php

require_once __DIR__ . "/../../Model/db.php";

class TeacherModel extends Database
{
    public function getBatches($teacherId)
    {
        $sql = "SELECT b.id, b.name, b.status, b.schedule_text, b.room, b.capacity,
                       c.name AS course_name
                FROM batches b JOIN courses c ON c.id = b.course_id
                WHERE b.teacher_id = ?
                ORDER BY b.status, b.name, b.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $teacherId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getStudents($teacherId)
    {
        $sql = "SELECT e.student_id, e.batch_id, e.start_month, e.end_month, e.on_leave,
                       u.full_name, u.phone, b.name AS batch_name, b.status
                FROM enrollments e
                JOIN users u ON u.id = e.student_id
                JOIN batches b ON b.id = e.batch_id
                WHERE b.teacher_id = ?
                ORDER BY u.full_name, e.student_id, b.name";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $teacherId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getExams($teacherId, $batchId)
    {
        $sql = "SELECT exams.id, title, exam_date, total_marks
                FROM exams JOIN batches ON batches.id = exams.batch_id
                WHERE batches.teacher_id = ? AND batches.id = ?
                ORDER BY exam_date DESC, exams.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $teacherId, $batchId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Attendance uses the class date. Marks use the selected exam's date.
    // The first and last enrollment months both count.
    public function getRoster($teacherId, $batchId, $date, $examId = 0, $lock = false)
    {
        $month = substr($date, 0, 7) . "-01";
        $sql = "SELECT e.id AS enrollment_id, e.student_id, u.full_name, e.on_leave,
                       a.status, m.obtained_marks
                FROM enrollments e
                JOIN batches b ON b.id = e.batch_id
                JOIN users u ON u.id = e.student_id
                LEFT JOIN attendance a ON a.enrollment_id = e.id AND a.class_date = ?
                LEFT JOIN marks m ON m.student_id = e.student_id AND m.exam_id = ?
                WHERE b.teacher_id = ? AND b.id = ?
                  AND e.start_month <= ? AND (e.end_month IS NULL OR e.end_month >= ?)
                ORDER BY u.full_name, e.student_id";
        if ($lock) {
            $sql .= " FOR UPDATE";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siiiss", $date, $examId, $teacherId, $batchId, $month, $month);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function createExam($batchId, $title, $date, $total)
    {
        $sql = "INSERT INTO exams (batch_id, title, exam_date, total_marks)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issi", $batchId, $title, $date, $total);
        $stmt->execute();
        return $stmt->insert_id;
    }

    public function saveAttendance($date, $statuses)
    {
        // The unique enrollment and date pair makes a second save a correction.
        $sql = "INSERT INTO attendance (enrollment_id, class_date, status)
                VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = ?";
        $stmt = $this->conn->prepare($sql);
        foreach ($statuses as $enrollmentId => $status) {
            $stmt->bind_param("isss", $enrollmentId, $date, $status, $status);
            $stmt->execute();
        }
    }

    public function saveMarks($examId, $marks)
    {
        $sql = "INSERT INTO marks (exam_id, student_id, obtained_marks)
                VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE obtained_marks = ?";
        $stmt = $this->conn->prepare($sql);
        $clear = $this->conn->prepare("DELETE FROM marks WHERE exam_id = ? AND student_id = ?");

        foreach ($marks as $studentId => $score) {
            if ($score === "") {
                // A missing mark has no row. A score of zero is saved below.
                $clear->bind_param("ii", $examId, $studentId);
                $clear->execute();
            } else {
                $stmt->bind_param("iiii", $examId, $studentId, $score, $score);
                $stmt->execute();
            }
        }
    }

    public function begin()
    {
        $this->conn->begin_transaction();
    }

    // Recheck the assignment inside the transaction before writing any records.
    public function lockBatch($teacherId, $batchId)
    {
        $sql = "SELECT id FROM batches WHERE teacher_id = ? AND id = ? FOR UPDATE";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $teacherId, $batchId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function commit()
    {
        $this->conn->commit();
    }

    public function rollback()
    {
        $this->conn->rollback();
    }
}
