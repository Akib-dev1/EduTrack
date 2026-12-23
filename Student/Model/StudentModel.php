<?php

require_once __DIR__ . "/../../Model/db.php";

class StudentModel extends Database
{
    public function getProfile($studentId)
    {
        $sql = "SELECT id, full_name, username, phone, campus
                FROM users
                WHERE id = ? AND role = 'student' AND is_active = 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $profile = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $profile;
    }

    // Sum payments per enrollment. Multiple receipts must not repeat the monthly fee.
    public function getMonthlyFees($studentId, $month)
    {
        $sql = "SELECT batches.name AS batch_name, batches.status AS batch_status,
                       courses.name AS course_name, users.full_name AS teacher_name,
                       batches.schedule_text, enrollments.on_leave,
                       enrollments.agreed_monthly_fee,
                       COALESCE(SUM(payments.amount), 0) AS paid
                FROM enrollments
                JOIN batches ON batches.id = enrollments.batch_id
                JOIN courses ON courses.id = batches.course_id
                JOIN users ON users.id = batches.teacher_id
                LEFT JOIN payments ON payments.enrollment_id = enrollments.id
                                  AND payments.billing_month = ?
                WHERE enrollments.student_id = ?
                  AND start_month <= ? AND (end_month IS NULL OR end_month >= ?)
                GROUP BY enrollments.id, batches.name, batches.status, courses.name,
                         users.full_name, batches.schedule_text, enrollments.on_leave,
                         enrollments.agreed_monthly_fee
                ORDER BY batches.name, enrollments.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siss", $month, $studentId, $month, $month);
        $stmt->execute();
        $fees = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $fees;
    }

    public function getCourses($studentId)
    {
        $sql = "SELECT courses.name AS course_name, batches.name AS batch_name,
                       users.full_name AS teacher_name, batches.schedule_text,
                       batches.status AS batch_status, agreed_monthly_fee,
                       start_month, end_month, on_leave
                FROM enrollments
                JOIN batches ON batches.id = enrollments.batch_id
                JOIN courses ON courses.id = batches.course_id
                JOIN users ON users.id = batches.teacher_id
                WHERE enrollments.student_id = ?
                ORDER BY start_month DESC, batches.name";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $courses;
    }

    // Include earlier batches so students can look up their past records.
    public function getBatches($studentId)
    {
        $sql = "SELECT batches.id, batches.name
                FROM enrollments
                JOIN batches ON batches.id = enrollments.batch_id
                WHERE enrollments.student_id = ?
                ORDER BY batches.name, batches.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $batches = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $batches;
    }

    public function getAttendance($studentId, $month)
    {
        $sql = "SELECT attendance.class_date, attendance.status, batches.id AS batch_id,
                       batches.name AS batch_name
                FROM attendance
                JOIN enrollments ON enrollments.id = attendance.enrollment_id
                JOIN batches ON batches.id = enrollments.batch_id
                WHERE enrollments.student_id = ?
                  AND attendance.class_date BETWEEN ? AND LAST_DAY(?)
                  AND start_month <= ? AND (end_month IS NULL OR end_month >= ?)
                ORDER BY attendance.class_date DESC, batches.name";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issss", $studentId, $month, $month, $month, $month);
        $stmt->execute();
        $attendance = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $attendance;
    }

    // Keep exams without a mark. Only this student's mark can match the exam.
    public function getResults($studentId)
    {
        $sql = "SELECT exams.title, exams.exam_date, exams.total_marks,
                       marks.obtained_marks, batches.id AS batch_id, batches.name AS batch_name
                FROM enrollments
                JOIN batches ON batches.id = enrollments.batch_id
                JOIN exams ON exams.batch_id = batches.id
                LEFT JOIN marks ON marks.exam_id = exams.id
                               AND marks.student_id = enrollments.student_id
                WHERE enrollments.student_id = ?
                  AND exams.exam_date >= start_month
                  AND (end_month IS NULL OR exams.exam_date <= LAST_DAY(end_month))
                ORDER BY exams.exam_date DESC, exams.id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $results;
    }
}
