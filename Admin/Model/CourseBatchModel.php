<?php

require_once __DIR__ . "/BatchModel.php";

// Database opens the connection. This model uses it for courses and batches.
class CourseBatchModel extends BatchModel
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

    public function deleteCourse($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows;
        $stmt->close();
        return $deleted;
    }

    public function deleteBatch($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM batches WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows;
        $stmt->close();
        return $deleted;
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
                       batches.schedule_text, batches.monthly_fee, batches.status, batches.capacity,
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

    public function createBatch($name, $courseId, $teacherId, $schedule, $fee, $status, $capacity)
    {
        $sql = "INSERT INTO batches
                (name, course_id, teacher_id, schedule_text, monthly_fee, status, capacity)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siisssi", $name, $courseId, $teacherId, $schedule, $fee, $status, $capacity);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function updateBatch($id, $name, $courseId, $teacherId, $schedule, $fee, $status, $capacity)
    {
        // Lock the batch so another admin cannot enroll someone during the check.
        $this->conn->begin_transaction();
        $stmt = $this->conn->prepare("SELECT id FROM batches WHERE id = ? FOR UPDATE");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $found = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$found) {
            $this->conn->rollback();
            throw new InvalidArgumentException("Batch no longer exists.");
        }

        // No extra seats are needed when editing the capacity itself.
        $month = date("Y-m-01");
        if (!$this->hasSpace($id, 0, $month, null, $capacity, 0)) {
            $this->conn->rollback();
            throw new InvalidArgumentException("Capacity is too small for current or future enrollments.");
        }

        // Existing enrollments keep their own agreed fee.
        $sql = "UPDATE batches
                SET name = ?, course_id = ?, teacher_id = ?,
                    schedule_text = ?, monthly_fee = ?, status = ?, capacity = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siisssii", $name, $courseId, $teacherId, $schedule, $fee, $status, $capacity, $id);
        $result = $stmt->execute();
        $stmt->close();

        $this->conn->commit();
        return $result;
    }
}
