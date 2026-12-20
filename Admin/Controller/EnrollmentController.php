<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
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
        $message = enrollStudents($model);
    } elseif (in_array($action, ["edit", "end", "reenroll", "cancel", "transfer"], true)) {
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

    if ($e->getCode() == 1451) {
        sendError("This enrollment has linked records. Use End Enrollment to keep its history.", 409);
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

// Check the whole selection before inserting any students.
function checkAvailability($model, $students, $batchId, $id, $start, $end)
{
    $batch = $model->getActiveBatch($batchId);
    if (!$batch) {
        throw new InvalidArgumentException("Choose an active batch with an active course and teacher.");
    }

    foreach ($students as $studentId) {
        if (!$model->isActiveStudent($studentId)) {
            throw new InvalidArgumentException("Student #$studentId is unavailable. Refresh the list.");
        }

        if ($id === 0 && $model->enrollmentExists($studentId, $batchId)) {
            throw new InvalidArgumentException(
                "Student #$studentId already has an enrollment in this batch. Check the existing record."
            );
        }
    }

    if (!$model->hasSpace($batchId, $id, $start, $end, $batch["capacity"], count($students))) {
        throw new InvalidArgumentException("Not enough seats for the selected months. No changes were saved.");
    }

    // New enrollments and transfers use the latest fee. Date edits keep the agreed fee.
    if ($id === 0 && getInput("previewFee") !== $batch["monthly_fee"]) {
        throw new InvalidArgumentException("Refresh the page to confirm the current batch fee.");
    }

    return $batch["monthly_fee"];
}

function enrollStudents($model)
{
    $selected = $_POST["enrollStudent"] ?? [];
    if (!is_array($selected) || empty($selected)) {
        throw new InvalidArgumentException("Select at least one student.");
    }

    $students = [];
    foreach ($selected as $value) {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        if (!$id || $id < 1 || in_array($id, $students, true)) {
            throw new InvalidArgumentException("Select valid students only once.");
        }
        $students[] = $id;
    }

    $batchId = getId("enrollBatch");
    $start = getMonth("enrollStart");
    $end = getMonth("enrollEnd");
    checkDates($start, $end);
    $fee = checkAvailability($model, $students, $batchId, 0, $start, $end);

    foreach ($students as $studentId) {
        $model->createEnrollment($studentId, $batchId, $start, $end, $fee);
    }

    return count($students) === 1 ? "Student enrolled successfully." : count($students) . " students enrolled.";
}

function transferStudent($model, $id, $record)
{
    $batchId = getId("enrollBatch");
    $month = getMonth("transferMonth");
    $start = $record["start_month"];
    $end = $record["end_month"];
    $studentId = $record["student_id"];

    if ($batchId == $record["batch_id"]) {
        throw new InvalidArgumentException("Choose a different batch.");
    }
    if ($month < $start || ($end !== null && $month > $end)) {
        throw new InvalidArgumentException("Choose a month within the enrollment period.");
    }

    // A transfer from the first month replaces the original assignment.
    // Otherwise keep the old batch and its fee through the preceding month.
    $lastMonth = date("Y-m-01", strtotime("$month -1 month"));
    if ($model->hasRecordsOutsideDates($id, $start, $lastMonth)) {
        throw new InvalidArgumentException("Choose a month after the last payment, attendance or exam record.");
    }

    $fee = checkAvailability($model, [$studentId], $batchId, 0, $month, $end);
    if ($month === $start) {
        $model->moveEnrollment($id, $batchId, $fee);
    } else {
        $model->updateDates($id, $start, $lastMonth);
        $model->createEnrollment($studentId, $batchId, $month, $end, $fee);
    }

    return "Batch changed successfully.";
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

    if ($action === "transfer" || $action === "cancel") {
        if (getId("originalBatch") != $record["batch_id"]) {
            throw new InvalidArgumentException("The batch has changed. Refresh the list.");
        }

        if ($action === "transfer") {
            return transferStudent($model, $id, $record);
        }

        if ($model->hasRecordsOutsideDates($id, null, null)) {
            throw new InvalidArgumentException("This enrollment has payments, attendance or marks. Keep it for history.");
        }
        $model->cancelEnrollment($id);
        return "Enrollment canceled and removed.";
    }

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
        checkAvailability($model, [$record["student_id"]], $record["batch_id"], $id, $start, $end);
    }

    if ($model->hasRecordsOutsideDates($id, $start, $end)) {
        throw new InvalidArgumentException(
            "The dates must include all existing payments, attendance and exam marks."
        );
    }

    $model->updateDates($id, $start, $end);
    return $message;
}
