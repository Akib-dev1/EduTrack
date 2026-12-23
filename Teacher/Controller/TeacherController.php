<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
require_once __DIR__ . "/../Model/TeacherModel.php";
require_once __DIR__ . "/SaveController.php";

if (!isset($page)) {
    http_response_code(404);
    exit();
}

function validId($value)
{
    $id = filter_var($value, FILTER_VALIDATE_INT);
    if (!$id || $id < 1 || $id > 2147483647) {
        throw new InvalidArgumentException("Choose a valid record.");
    }
    return $id;
}

function validDate($value)
{
    if (!is_string($value) || !preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $value, $parts)
        || !checkdate($parts[2], $parts[3], $parts[1])) {
        throw new InvalidArgumentException("Choose a valid date.");
    }
    return $value;
}

function findExam($exams, $examId)
{
    foreach ($exams as $exam) {
        if ($exam["id"] == $examId) {
            return $exam;
        }
    }
    throw new InvalidArgumentException("Choose an exam from the selected batch.");
}

function enrollmentStatus($row, $month)
{
    if ($row["start_month"] > $month) return "Upcoming";
    if ($row["end_month"] !== null && $row["end_month"] < $month) return "Ended";
    return $row["on_leave"] ? "On leave" : "Active";
}

function sendJson($data, $status = 200)
{
    http_response_code($status);
    header("Content-Type: application/json");
    echo json_encode($data);
    exit();
}

header("Cache-Control: no-store");
date_default_timezone_set("Asia/Dhaka");
$today = date("Y-m-d");
$month = date("Y-m-01");
$post = $_SERVER["REQUEST_METHOD"] === "POST";
$json = ($_GET["format"] ?? "") === "json";

try {
    checkAuth("teacher");
    $teacherId = (int) $_SESSION["user_id"];
    if (!isset($_SESSION["teacher_token"])) {
        $_SESSION["teacher_token"] = bin2hex(random_bytes(32));
    }
    $token = $_SESSION["teacher_token"];
    if ($post) {
        if (($_POST["token"] ?? "") !== $token) {
            sendJson(["message" => "Please refresh the page before saving."], 403);
        }
        sendJson(saveClass(new TeacherModel(), $teacherId, $page));
    }
    if ($_SERVER["REQUEST_METHOD"] !== "GET") {
        http_response_code(405);
        exit("Invalid request method.");
    }

    // Normal requests display the page. AJAX requests load its current data.
    $export = $page === "exam-marks" && isset($_GET["csv"], $_GET["exam"]) && !$json;
    if (!$json && !$export) {
        return;
    }

    $model = new TeacherModel();
    $batches = array_column($model->getBatches($teacherId), null, "id");
    $batchId = isset($_GET["batch"]) ? validId($_GET["batch"]) : 0;
    if ($batchId && !isset($batches[$batchId])) {
        sendJson(["message" => "This batch is not assigned to you."], 403);
    }

    $data = ["batches" => array_values($batches)];
    $rows = [];
    if ($page === "dashboard" || $page === "students") {
        $students = $model->getStudents($teacherId);
    }
    if ($page === "dashboard") {
        $counts = [];
        $activeStudents = [];
        foreach ($students as $student) {
            $status = enrollmentStatus($student, $month);
            if ($status === "Upcoming" || $status === "Ended") continue;
            $id = $student["batch_id"];
            $counts[$id] = ($counts[$id] ?? 0) + 1;
            if ($student["status"] === "active") {
                $activeStudents[$student["student_id"]] = true;
            }
        }

        $activeCount = 0;
        $classes = 0;
        $unknownDays = false;
        foreach ($batches as $batch) {
            if ($batch["status"] !== "active") continue;
            $activeCount++;
            // Admin stores one weekly session per selected weekday.
            preg_match_all('/\b(Sun|Mon|Tue|Wed|Thu|Fri|Sat)[a-z]*\b/i', $batch["schedule_text"], $days);
            if (!$days[0]) $unknownDays = true;
            $classes += count(array_unique($days[1]));
        }
        $data["active"] = $activeCount;
        $data["students"] = count($activeStudents);
        $data["classes"] = $unknownDays ? null : $classes;
        $data["counts"] = $counts;
    } elseif ($page === "students") {
        foreach ($students as $i => $student) {
            $students[$i]["status"] = enrollmentStatus($student, $month);
        }
        $data["students"] = $students;
    } elseif ($page === "attendance") {
        $date = validDate($_GET["date"] ?? $today);
        if ($date > $today) {
            throw new InvalidArgumentException("Attendance cannot be recorded for future dates.");
        }
        if ($batchId) {
            $rows = $model->getRoster($teacherId, $batchId, $date);
        }
        $data["today"] = $today;
        $data["date"] = $date;
        $data["rows"] = $rows;
    } elseif ($page === "exam-marks") {
        $exams = $batchId ? $model->getExams($teacherId, $batchId) : [];
        $examId = isset($_GET["exam"]) ? validId($_GET["exam"]) : 0;
        if ($examId) {
            $exam = findExam($exams, $examId);
            $rows = $model->getRoster($teacherId, $batchId, $exam["exam_date"], $examId);
            if ($export) {
                require __DIR__ . "/ExportMarks.php";
                exit();
            }
        }
        $data["exams"] = $exams;
        $data["rows"] = $rows;
    }
    sendJson($data);
} catch (InvalidArgumentException $e) {
    if ($post || $json) sendJson(["message" => $e->getMessage()], 422);
    http_response_code(422);
    exit(htmlspecialchars($e->getMessage()));
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Could not load or save these records. Please try again.";
    if ($post || $json) sendJson(["message" => $error], 500);
    http_response_code(500);
    exit($error);
}
