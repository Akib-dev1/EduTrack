<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
require_once __DIR__ . "/../../Model/UserModel.php";
require_once __DIR__ . "/../Model/EnrollmentModel.php";

checkAuth("admin");

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// A normal GET displays the page. AJAX requests only need JSON.
if ($_SERVER["REQUEST_METHOD"] === "GET" && ($_GET["format"] ?? "") !== "json") {
    return;
}

// Use the same local month as the database connection (+06:00).
date_default_timezone_set("Asia/Dhaka");
$currentMonth = date("Y-m-01");

try {
    $model = new EnrollmentModel();

    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        sendJson([
            "enrollments" => $model->getEnrollments(),
            "students" => $model->getStudents(),
            "batches" => $model->getBatches(),
            "currentMonth" => $currentMonth
        ]);
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        sendError("Invalid request method.", 405);
    }

    $token = $_POST["csrf_token"] ?? "";
    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"], $token)) {
        sendError("Invalid request. Please refresh the page.", 403);
    }

    // Check availability and save together. Roll back if any check fails.
    $model->beginSave();
    $action = getInput("action");

    if ($action === "enroll") {
        $message = enrollStudent($model);
    } elseif (in_array($action, ["edit", "end", "reenroll"], true)) {
        $message = changeEnrollment($model, $action, $currentMonth);
    } else {
        throw new InvalidArgumentException("Invalid enrollment action.");
    }

    $model->commitSave();
    sendJson(["success" => true, "message" => $message]);
} catch (InvalidArgumentException $e) {
    $model->cancelSave();
    sendError($e->getMessage());
} catch (mysqli_sql_exception $e) {
    if (isset($model) && $_SERVER["REQUEST_METHOD"] === "POST") {
        $model->cancelSave();
    }

    if ($e->getCode() == 1062) {
        sendError("This student already has an enrollment in this batch.", 409);
    }

    error_log($e->getMessage());
    sendError("Could not complete the database request. Please try again.", 500);
}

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

function getInput($name)
{
    $value = $_POST[$name] ?? "";

    if (!is_string($value)) {
        throw new InvalidArgumentException("Invalid form value.");
    }

    return trim($value);
}

function getId($name)
{
    $id = filter_var(getInput($name), FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        throw new InvalidArgumentException("Please select a valid record.");
    }

    return $id;
}

// HTML sends YYYY-MM. MySQL stores the first day of that month.
function getMonth($name)
{
    $month = getInput($name);

    if ($name === "enrollEnd" && $month === "") {
        return null;
    }

    if (!preg_match("/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/", $month)) {
        throw new InvalidArgumentException("Please enter a valid month and year.");
    }

    return $month . "-01";
}

function checkDates($start, $end)
{
    if ($end !== null && $end < $start) {
        throw new InvalidArgumentException("End month cannot be before start month.");
    }
}

function checkAvailability($model, $studentId, $batchId, $id, $start, $end)
{
    $userModel = new UserModel();
    $student = $userModel->getUserById($studentId);

    if (!$student || $student["role"] !== "student" || !$student["is_active"]) {
        throw new InvalidArgumentException("Please select an active student.");
    }

    $batch = $model->getActiveBatch($batchId);

    if (!$batch) {
        throw new InvalidArgumentException("Please select an active batch with an active course.");
    }

    if ($id === 0 && $model->enrollmentExists($studentId, $batchId)) {
        throw new InvalidArgumentException(
            "This student already has an enrollment in this batch. Use Edit Dates or Re-enroll."
        );
    }

    if (!$model->hasSpace($batchId, $id, $start, $end, $batch["capacity"])) {
        throw new InvalidArgumentException("This batch is full during the selected months.");
    }

    return $batch["monthly_fee"];
}

function enrollStudent($model)
{
    $studentId = getId("enrollStudent");
    $batchId = getId("enrollBatch");
    $start = getMonth("enrollStart");
    $end = getMonth("enrollEnd");
    checkDates($start, $end);

    // Always copy the database fee. The amount shown in the browser is a preview.
    $fee = checkAvailability($model, $studentId, $batchId, 0, $start, $end);

    if (isset($_POST["previewFee"]) && getInput("previewFee") !== $fee) {
        throw new InvalidArgumentException("The batch fee has changed. Refresh the page to review the new fee.");
    }

    $model->createEnrollment($studentId, $batchId, $start, $end, $fee);

    return "Student enrolled successfully.";
}

function changeEnrollment($model, $action, $currentMonth)
{
    $id = getId("enrollmentId");
    $record = $model->getEnrollmentById($id);

    if (!$record) {
        throw new InvalidArgumentException("Enrollment not found. Refresh the list.");
    }

    $start = $record["start_month"];
    $end = $record["end_month"];

    if ($action === "end") {
        if ($start > $currentMonth || ($end !== null && $end <= $currentMonth)) {
            throw new InvalidArgumentException("This enrollment cannot be ended this month.");
        }

        // The last month is inclusive. Charges stop from next month.
        $end = $currentMonth;
        $message = "Enrollment ends this month. Future monthly charges have stopped.";
    } elseif ($action === "reenroll") {
        if ($end === null || $end >= $currentMonth) {
            throw new InvalidArgumentException("Only ended enrollments can be reopened.");
        }

        $end = null;
        $message = "Student re-enrolled at the original monthly fee.";
    } else {
        $start = getMonth("enrollStart");
        $end = getMonth("enrollEnd");
        checkDates($start, $end);
        $message = "Enrollment dates updated successfully.";
    }

    // Adding months requires an available seat. Shortening an old record does not.
    $earlierStart = $start < $record["start_month"];
    $laterEnd = $record["end_month"] !== null && ($end === null || $end > $record["end_month"]);

    if ($earlierStart || $laterEnd) {
        checkAvailability($model, $record["student_id"], $record["batch_id"], $id, $start, $end);
    }

    if ($model->hasRecordsOutsideDates($id, $start, $end)) {
        throw new InvalidArgumentException(
            "The dates must include all existing payments, attendance and exam marks."
        );
    }

    $model->updateDates($id, $start, $end);
    return $message;
}
