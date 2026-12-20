<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
require_once __DIR__ . "/../../Model/UserModel.php";
require_once __DIR__ . "/../Model/CourseBatchModel.php";

// Week 10. Check the admin session before sending HTML or JSON.
checkAuth("admin");

// The hidden token ties a submitted form to this session, just like User Management.
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// A normal page visit continues into admin_courses-batches.php.
// JavaScript adds ?format=json to ask for data or submit a form.
if (($_GET["format"] ?? "") !== "json" && $_SERVER["REQUEST_METHOD"] === "GET") {
    return;
}

try {
    $model = new CourseBatchModel();

    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        sendJson([
            "courses" => $model->getAllCourses(),
            "batches" => $model->getAllBatches(),
            "teachers" => $model->getActiveTeachers()
        ]);
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        sendError("Invalid request method.", 405);
    }

    $token = getInput("csrf_token");

    if (!hash_equals($_SESSION["csrf_token"], $token)) {
        sendError("Invalid request. Please refresh the page.", 403);
    }

    $action = getInput("action");

    if ($action === "createCourse" || $action === "editCourse") {
        $message = saveCourse($model, $action);
    } elseif ($action === "createBatch" || $action === "editBatch") {
        $message = saveBatch($model, $action);
    } else {
        sendError("Invalid action.");
    }

    sendJson(["success" => true, "message" => $message]);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    sendError("Database operation failed.", 500);
}

// Week 12. Stop after the JSON so the page's HTML is not added to the reply.
function sendJson($data, $status = 200)
{
    http_response_code($status);
    header("Content-Type: application/json");
    header("Cache-Control: no-store");
    echo json_encode($data);
    exit();
}

function sendError($message, $status = 422)
{
    sendJson(["success" => false, "message" => $message], $status);
}

// Week 9. Read the field by its HTML name and remove extra spaces.
function getInput($name)
{
    $value = $_POST[$name] ?? "";

    if (!is_string($value)) {
        return "";
    }

    return trim($value);
}

function getId($name)
{
    $id = filter_var(getInput($name), FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        sendError("Please select a valid record.");
    }

    return $id;
}

// The same course form is used for Add and Edit.
function saveCourse($model, $action)
{
    $name = getInput("courseName");
    $description = getInput("courseDesc");
    $status = getInput("courseStatus");

    if ($name === "" || mb_strlen($name) > 120) {
        sendError("Enter a course name of 1 to 120 characters.");
    }

    if ($description === "") {
        sendError("Course description is required.");
    }

    // A MySQL TEXT column holds at most 65,535 bytes.
    if (strlen($description) > 65535) {
        sendError("Course description is too long.");
    }

    // The form sends words, but courses.is_active stores 1 or 0.
    if ($status === "active") {
        $isActive = 1;
    } elseif ($status === "inactive") {
        $isActive = 0;
    } else {
        sendError("Invalid course status.");
    }

    if ($action === "createCourse") {
        $model->createCourse($name, $description, $isActive);
        return "Course created successfully.";
    }

    $id = getId("courseId");

    if (!$model->getCourseById($id)) {
        sendError("Course not found.");
    }

    $model->updateCourse($id, $name, $description, $isActive);
    return "Course updated successfully.";
}

// Example input is "Sunday, Tuesday: 5:30-6:30 PM".
function validateSchedule($schedule)
{
    // Split at the first colon only. The times can also contain colons.
    $parts = explode(":", $schedule, 2);

    if (count($parts) !== 2 || mb_strlen($schedule) > 255) {
        return "Enter a schedule like Sunday, Tuesday: 5-6 PM.";
    }

    $days = explode(",", $parts[0]);
    $validDays = [
        "sun", "mon", "tue", "wed", "thu", "fri", "sat",
        "sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"
    ];

    foreach ($days as $day) {
        if (!in_array(strtolower(trim($day)), $validDays, true)) {
            return "Enter valid weekdays separated by commas.";
        }
    }

    // Hours run from 1 to 12. Minutes are optional and run from 00 to 59.
    $time = "(0?[1-9]|1[0-2])(:[0-5][0-9])?";
    // The u flag lets PHP read the longer dash used in the example rows.
    $range = "/^$time\s*(AM|PM)?\s*[-–]\s*$time\s*(AM|PM)$/iu";

    if (!preg_match($range, trim($parts[1]))) {
        return "Enter a time range like 5-6 PM or 5:30-6:30 PM.";
    }

    return "";
}

function saveBatch($model, $action)
{
    $name = getInput("batchName");
    $courseId = getId("batchCourse");
    $teacherId = getId("batchTeacher");
    $schedule = getInput("batchSchedule");
    $fee = getInput("batchFee");
    $status = getInput("batchStatus");

    if ($name === "" || mb_strlen($name) > 120) {
        sendError("Enter a batch name of 1 to 120 characters.");
    }

    $error = validateSchedule($schedule);
    if ($error !== "") {
        sendError($error);
    }

    // DECIMAL(12,2) allows 10 digits before the decimal point and 2 after.
    if (!preg_match("/^[0-9]{1,10}(\.[0-9]{1,2})?$/", $fee) || $fee <= 0) {
        sendError("Enter a positive monthly fee with up to two decimal places.");
    }

    if (!in_array($status, ["active", "upcoming", "inactive"], true)) {
        sendError("Invalid batch status.");
    }

    $keepCourse = false;
    $keepTeacher = false;

    if ($action === "editBatch") {
        $id = getId("batchId");
        $batch = $model->getBatchById($id);

        if (!$batch) {
            sendError("Batch not found.");
        }

        // Closing an old batch should not force a change to its original assignments.
        if ($status === "inactive") {
            $keepCourse = $batch["course_id"] == $courseId;
            $keepTeacher = $batch["teacher_id"] == $teacherId;
        }
    }

    // Check the submitted IDs again because a dropdown can be out of date.
    $course = $model->getCourseById($courseId);

    if (!$course || (!$keepCourse && !$course["is_active"])) {
        sendError("Please select an active course.");
    }

    $userModel = new UserModel();
    $teacher = $userModel->getUserById($teacherId);

    if (!$teacher || $teacher["role"] !== "teacher") {
        sendError("Please select a teacher.");
    }

    if (!$keepTeacher && !$teacher["is_active"]) {
        sendError("Please select an active teacher.");
    }

    if ($action === "createBatch") {
        $model->createBatch($name, $courseId, $teacherId, $schedule, $fee, $status);
        return "Batch created successfully.";
    }

    $model->updateBatch($id, $name, $courseId, $teacherId, $schedule, $fee, $status);
    return "Batch updated successfully.";
}
