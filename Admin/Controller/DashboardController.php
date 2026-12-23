<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
require_once __DIR__ . "/../Model/DashboardModel.php";

checkAuth("admin");

// The dashboard only reads data. The first GET displays the page.
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    sendJson(["message" => "Invalid request method."], 405);
}

if (($_GET["format"] ?? "") !== "json") {
    return;
}

// Enrollment and billing dates are stored as the first day of the month.
date_default_timezone_set("Asia/Dhaka");
$month = date("Y-m-01");

try {
    $model = new DashboardModel();

    sendJson([
        "month" => date("F Y"),
        "students" => $model->getStudents($month),
        "teachers" => $model->getTeachers(),
        "attendance" => $model->getAttendance($month),
        "fees" => $model->getMonthlyFees($month),
        "paid" => $model->getMonthlyPayments($month),
        "batches" => $model->getBatches($month)
    ]);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    sendJson(["message" => "Could not load the dashboard. Please try again."], 500);
}

function sendJson($data, $status = 200)
{
    http_response_code($status);
    header("Content-Type: application/json");
    header("Cache-Control: no-store");
    echo json_encode($data);
    exit();
}
