<?php

require_once __DIR__ . "/../../Model/db.php";

class DashboardModel extends Database
{
    // A student can join several batches. Count each account only once.
    public function getStudents($month)
    {
        $sql = "SELECT COUNT(DISTINCT users.id) AS total,
                       COUNT(DISTINCT enrollments.student_id) AS enrolled
                FROM users
                LEFT JOIN enrollments ON users.id = enrollments.student_id
                    AND start_month <= ? AND (end_month IS NULL OR end_month >= ?)
                WHERE users.role = 'student' AND users.is_active = 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $month, $month);
        $stmt->execute();
        $students = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $students;
    }

    public function getTeachers()
    {
        $sql = "SELECT COUNT(DISTINCT users.id) AS total,
                       COUNT(DISTINCT batches.teacher_id) AS assigned
                FROM users
                LEFT JOIN batches ON users.id = batches.teacher_id AND batches.status = 'active'
                WHERE users.role = 'teacher' AND users.is_active = 1";

        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function getAttendance($month)
    {
        $sql = "SELECT COUNT(*) AS total,
                       COUNT(CASE WHEN status = 'present' THEN 1 END) AS present
                FROM attendance
                WHERE class_date BETWEEN ? AND CURDATE()";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $month);
        $stmt->execute();
        $attendance = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $attendance;
    }

    // Add fees and payments separately. One enrollment may have several payments.
    public function getMonthlyFees($month)
    {
        $sql = "SELECT COALESCE(SUM(agreed_monthly_fee), 0) AS fees
                FROM enrollments
                WHERE start_month <= ? AND (end_month IS NULL OR end_month >= ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $month, $month);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row["fees"];
    }

    public function getMonthlyPayments($month)
    {
        $sql = "SELECT COALESCE(SUM(amount), 0) AS paid
                FROM payments WHERE billing_month = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $month);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row["paid"];
    }

    // Keep the date checks in the LEFT JOIN so empty batches still appear.
    public function getBatches($month)
    {
        $sql = "SELECT batches.id, batches.name, batches.schedule_text, batches.status,
                       batches.monthly_fee, batches.capacity, courses.name AS course_name,
                       users.full_name AS teacher_name, COUNT(enrollments.id) AS enrolled
                FROM batches
                JOIN courses ON batches.course_id = courses.id
                JOIN users ON batches.teacher_id = users.id
                LEFT JOIN enrollments ON batches.id = enrollments.batch_id
                    AND start_month <= ? AND (end_month IS NULL OR end_month >= ?)
                GROUP BY batches.id, batches.name, batches.schedule_text, batches.status,
                         batches.monthly_fee, batches.capacity, courses.name, users.full_name
                ORDER BY batches.status, batches.name, batches.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $month, $month);
        $stmt->execute();
        $batches = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $batches;
    }
}
