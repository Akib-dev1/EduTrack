<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
require_once __DIR__ . "/../Model/StudentModel.php";

// Each view sets its page name. The student ID always comes from the session.
if (!isset($page)) {
    http_response_code(404);
    exit();
}

header("Cache-Control: no-store");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    http_response_code(405);
    exit("Invalid request method.");
}

date_default_timezone_set("Asia/Dhaka");
$currentMonth = date("Y-m-01");
$ajax = ($_GET["format"] ?? "") === "json";

try {
    checkAuth("student");
    $studentId = (int) $_SESSION["user_id"];
    $model = new StudentModel();

    $profile = $model->getProfile($studentId);
    if (!$profile) {
        header("Location: ../login.html?error=unauthorized");
        exit();
    }

    if (!$ajax) return;

    $data = ["profile" => $profile];
    if ($page === "dashboard") {
        $fees = $model->getMonthlyFees($studentId, $currentMonth);
        $totalExpected = 0;
        $totalPaid = 0;
        $totalDue = 0;
        $unpaidCount = 0;

        // Add integer paisa so partial payments keep their exact value.
        foreach ($fees as $index => $fee) {
            $expected = toPaisa($fee["agreed_monthly_fee"]);
            $paid = toPaisa($fee["paid"]);
            $due = max(0, $expected - $paid);
            $fees[$index]["expected"] = showFee($expected);
            $fees[$index]["paid"] = showFee($paid);
            $fees[$index]["due"] = showFee($due);
            $fees[$index]["status"] = !$due ? "Paid" : ($paid ? "Partially paid" : "Unpaid");
            $totalExpected += $expected;
            $totalPaid += $paid;
            $totalDue += $due;
            if ($due > 0) {
                $unpaidCount++;
            }
        }
        $data["fees"] = $fees;
        $data["month"] = date("F Y");
        $data["expected"] = showFee($totalExpected);
        $data["paid"] = showFee($totalPaid);
        $data["due"] = showFee($totalDue);
        $data["unpaidCount"] = $unpaidCount;
    } elseif ($page === "courses") {
        $courses = $model->getCourses($studentId);
        foreach ($courses as $index => $course) {
            $courses[$index]["status"] = enrollmentStatus($course, $currentMonth);
            $courses[$index]["fee"] = showFee(toPaisa($course["agreed_monthly_fee"]));
            $courses[$index]["start"] = date("F Y", strtotime($course["start_month"]));
            $courses[$index]["end"] = $course["end_month"] ? date("F Y", strtotime($course["end_month"])) : "Ongoing";
        }
        $data["courses"] = $courses;
    } elseif ($page === "attendance") {
        $month = $_GET["month"] ?? date("Y-m");
        if (!is_string($month) || !preg_match("/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D", $month)) {
            sendJson(["message" => "Choose a valid month and year."], 422);
        }
        $data["batches"] = $model->getBatches($studentId);
        $data["attendance"] = $model->getAttendance($studentId, $month . "-01");
    } elseif ($page === "results") {
        $data["batches"] = $model->getBatches($studentId);
        $data["results"] = $model->getResults($studentId);
    }
    sendJson($data);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Could not load your student records. Please try again.";
    if ($ajax) sendJson(["message" => $error], 500);
    http_response_code(500);
    exit($error);
}

function sendJson($data, $status = 200)
{
    header("Content-Type: application/json");
    http_response_code($status);
    echo json_encode($data);
    exit();
}

function toPaisa($amount)
{
    return (int) round($amount * 100);
}

function showFee($paisa)
{
    $decimals = $paisa % 100 === 0 ? 0 : 2;
    return "৳ " . number_format($paisa / 100, $decimals);
}

function enrollmentStatus($course, $month)
{
    if ($course["start_month"] > $month) {
        return "upcoming";
    }
    if ($course["end_month"] !== null && $course["end_month"] < $month) {
        return "ended";
    }
    return "active";
}
