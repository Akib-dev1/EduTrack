<?php

require_once __DIR__ . "/../../Model/db.php";

// Database opens the connection. This model uses it for courses and batches.
class CourseBatchModel extends Database
{
    // Courses

    public function getAllCourses()
    {
        $sql = "SELECT id, name, description, course_code, is_active
                FROM courses
                ORDER BY id DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getCourseById($id)
    {
        $sql = "SELECT id, is_active FROM courses WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $course = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $course;
    }

    public function createCourse($name, $description, $isActive)
    {
        $sql = "INSERT INTO courses (name, description, is_active)
                VALUES (?, ?, ?)";

        // Match each ? in order. The two strings use s and the integer uses i.
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $description, $isActive);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function updateCourse($id, $name, $description, $isActive)
    {
        $sql = "UPDATE courses
                SET name = ?, description = ?, is_active = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssii", $name, $description, $isActive, $id);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Batches

    public function getActiveTeachers()
    {
        $sql = "SELECT id, full_name
                FROM users
                WHERE role = 'teacher' AND is_active = 1
                ORDER BY full_name";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllBatches()
    {
        // The table displays names. The edit form needs the matching IDs.
        $sql = "SELECT batches.id, batches.name, batches.course_id, batches.teacher_id,
                       batches.schedule_text, batches.monthly_fee, batches.status,
                       courses.name AS course_name, users.full_name AS teacher_name
                FROM batches
                JOIN courses ON batches.course_id = courses.id
                JOIN users ON batches.teacher_id = users.id
                ORDER BY batches.id DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBatchById($id)
    {
        $sql = "SELECT id, course_id, teacher_id FROM batches WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $batch = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $batch;
    }

    public function createBatch($name, $courseId, $teacherId, $schedule, $fee, $status)
    {
        $sql = "INSERT INTO batches
                (name, course_id, teacher_id, schedule_text, monthly_fee, status)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siisss", $name, $courseId, $teacherId, $schedule, $fee, $status);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function updateBatch($id, $name, $courseId, $teacherId, $schedule, $fee, $status)
    {
        // Existing enrollments keep their own agreed fee.
        $sql = "UPDATE batches
                SET name = ?, course_id = ?, teacher_id = ?,
                    schedule_text = ?, monthly_fee = ?, status = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siisssi", $name, $courseId, $teacherId, $schedule, $fee, $status, $id);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
}
