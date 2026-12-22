<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
require_once __DIR__ . "/../Model/AccountantModel.php";
require_once __DIR__ . "/PaymentController.php";

if (!isset($page)) {
    http_response_code(404);
    exit();
}

function sendJson($data, $status = 200)
{
    http_response_code($status);
    header("Content-Type: application/json");
    echo json_encode($data);
    exit();
}

function showError($message, $status)
{
    global $ajax;
    if ($ajax) {
        sendJson(["message" => $message], $status);
    }
    http_response_code($status);
    exit(htmlspecialchars($message));
}

// Keep one token per open form. Background reads never consume a token.
function paymentToken($page)
{
    $token = bin2hex(random_bytes(32));
    $_SESSION["payment_forms"][$token] = $page;
    $_SESSION["payment_forms"] = array_slice($_SESSION["payment_forms"], -20, null, true);
    return $token;
}

function paymentRows($payments, $methods)
{
    foreach ($payments as $i => $payment) {
        $paid = toPaisa($payment["paid"]);
        $amount = toPaisa($payment["amount"]);
        $fee = toPaisa($payment["agreed_monthly_fee"]);
        $payments[$i]["code"] = paymentCode($payment["id"]);
        $payments[$i]["status"] = $paid >= $fee ? "Paid" : "Partial";
        $payments[$i]["maximum"] = number_format(($fee - $paid + $amount) / 100, 2, ".", "");
        $payments[$i]["method"] = $methods[$payment["method"]];
        $payments[$i]["formattedAmount"] = money($amount);
        $payments[$i]["monthLabel"] = date("M Y", strtotime($payment["billing_month"]));
        $payments[$i]["dateLabel"] = date("d M Y", strtotime($payment["payment_date"]));
    }
    return $payments;
}

header("Cache-Control: no-store");
date_default_timezone_set("Asia/Dhaka");
$today = date("Y-m-d");
$currentMonth = date("Y-m");
$methods = ["cash" => "Cash", "bkash" => "bKash", "bank_transfer" => "Bank transfer"];
$post = $_SERVER["REQUEST_METHOD"] === "POST";
$balanceRequest = $page === "fee-collection" && isset($_GET["balance"]);
$ajax = $post || $balanceRequest || ($_GET["format"] ?? "") === "json";

try {
    checkAuth("accountant");

    if ($post) {
        if ($page !== "fee-collection" && $page !== "payment-history") {
            showError("This page does not accept payments.", 405);
        }
        $token = field($_POST["token"] ?? "");
        if (($_SESSION["payment_forms"][$token] ?? null) !== $page) {
            showError("This form has expired or was already saved. Check payment history and refresh.", 403);
        }
        $model = new AccountantModel();
        $editing = $page === "payment-history";
        $payment = readPayment($model, $editing, $methods);
        $id = $model->savePayment($payment, $_SESSION["user_id"]);
        unset($_SESSION["payment_forms"][$token]);
        $message = paymentCode($id) . ($editing ? " updated. " : " saved. ")
                                     . "Amount received " . money(toPaisa($payment["amount"]));
        sendJson(["id" => $id, "message" => $message, "token" => paymentToken($page)]);
    }
    if ($_SERVER["REQUEST_METHOD"] !== "GET") {
        showError("Invalid request method.", 405);
    }

    $month = billingMonth($_GET["month"] ?? $currentMonth);
    $monthValue = substr($month, 0, 7);
    if (!$ajax) {
        if ($page === "fee-collection" || $page === "payment-history") {
            $token = paymentToken($page);
        }
        return;
    }

    $model = new AccountantModel();
    $data = ["today" => $today, "month" => $monthValue, "monthName" => date("F Y", strtotime($month))];

    if ($balanceRequest) {
        $id = validId($_GET["enrollment"] ?? "");
        $bill = $model->getBalance($id, $month);
        sendJson([
            "expected" => money(toPaisa($bill["agreed_monthly_fee"])),
            "paid" => money(toPaisa($bill["paid"])),
            "remaining" => money($bill["remaining"]),
            "maximum" => number_format($bill["remaining"] / 100, 2, ".", ""),
            "lastDate" => $bill["last_date"]
        ]);
    }

    if ($page === "dashboard" || $page === "due-fees") {
        $fees = $model->getMonthlyFees($month);
        $previousDue = toPaisa($model->getPreviousDue($month));
        $expected = $paid = $outstanding = 0;
        $dues = [];
        foreach ($fees as $fee) {
            $charge = toPaisa($fee["agreed_monthly_fee"]);
            $received = toPaisa($fee["paid"]);
            $expected += $charge;
            $paid += $received;
            if ($charge > $received) {
                $outstanding += $charge - $received;
                $fee["charge"] = money($charge);
                $fee["partial"] = $received > 0;
                $fee["paid"] = money($received);
                $fee["due"] = money($charge - $received);
                $dues[] = $fee;
            }
        }
        $data["outstanding"] = money($outstanding);
        $data["previousDue"] = money($previousDue);
        if ($page === "dashboard") {
            $data["expected"] = money($expected);
            $data["paid"] = money($paid);
            $data["rate"] = $expected ? number_format($paid * 100 / $expected, 1) . "% collected" : "No fees";
            $data["payments"] = paymentRows($model->getPayments($month), $methods);
        } else {
            $data["studentCount"] = count(array_unique(array_column($dues, "student_id")));
            $data["batchCount"] = count(array_unique(array_column($dues, "batch_id")));
            $data["dues"] = $dues;
        }
    } elseif ($page === "fee-collection") {
        $enrollments = $model->getEnrollments();
        foreach ($enrollments as $i => $row) {
            $start = substr($row["start_month"], 0, 7);
            $end = $row["end_month"] ? substr($row["end_month"], 0, 7) : "ongoing";
            $fee = money(toPaisa($row["agreed_monthly_fee"]));
            $enrollments[$i]["label"] = $row["batch_name"] . " · $fee ($start – $end)";
        }
        $data["enrollments"] = $enrollments;
    } elseif ($page === "payment-history") {
        $payments = $model->getPayments();
        $data["payments"] = paymentRows($payments, $methods);
        $batches = array_column($payments, "batch_name", "batch_id");
        $students = array_column($payments, "full_name", "student_id");
        $months = array_unique(array_column($payments, "billing_month"));
        asort($students);
        asort($batches);
        rsort($months);
        $data["students"] = [];
        $data["batches"] = [];
        $data["months"] = [];
        foreach ($students as $id => $name) $data["students"][] = ["id" => $id, "name" => "$name (STU-$id)"];
        foreach ($batches as $id => $name) $data["batches"][] = ["id" => $id, "name" => $name];
        foreach ($months as $date) $data["months"][] = ["id" => $date, "name" => date("F Y", strtotime($date))];
    }
    sendJson($data);
} catch (InvalidArgumentException $e) {
    showError($e->getMessage(), 422);
} catch (Throwable $e) {
    error_log($e->getMessage());
    showError($post ? "Could not confirm the save. Check payment history before trying again."
                     : "Could not load the records. Please try again.", 500);
}
