<?php

function field($value)
{
    return is_string($value) ? trim($value) : "";
}

function validId($value)
{
    $id = filter_var($value, FILTER_VALIDATE_INT);
    if (!$id || $id < 1 || $id > 2147483647) {
        throw new InvalidArgumentException("Select a valid record.");
    }
    return $id;
}

function billingMonth($value)
{
    if (!preg_match('/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D', field($value))) {
        throw new InvalidArgumentException("Select a valid billing month.");
    }
    return field($value) . "-01";
}

// Keep amounts in integer paisa while adding and comparing payments.
function toPaisa($amount)
{
    return (int) round($amount * 100);
}

function money($paisa)
{
    return "৳" . number_format($paisa / 100, $paisa % 100 ? 2 : 0);
}

function paymentCode($id)
{
    return "PAY-" . str_pad($id, 4, "0", STR_PAD_LEFT);
}

function readPayment($model, $editing, $methods)
{
    $amount = field($_POST["amount"] ?? "");
    if (!preg_match('/^[0-9]{1,10}(\.[0-9]{1,2})?$/D', $amount) || toPaisa($amount) <= 0) {
        throw new InvalidArgumentException("Enter a positive amount with up to two decimal places.");
    }

    $date = field($_POST["date"] ?? "");
    if (!preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $date, $parts)
        || !checkdate($parts[2], $parts[3], $parts[1]) || $date > date("Y-m-d")) {
        throw new InvalidArgumentException("Enter a valid payment date no later than today.");
    }

    $payment = ["id" => 0, "date" => $date, "amount" => $amount];
    if ($editing) {
        // The original enrollment and billing month cannot be changed by the form.
        $payment["id"] = validId($_POST["id"] ?? "");
        $original = $model->getPayment($payment["id"]);
        $payment["enrollment"] = $original["enrollment_id"];
        $payment["month"] = $original["billing_month"];
    } else {
        $payment["student"] = validId($_POST["student"] ?? "");
        $payment["enrollment"] = validId($_POST["enrollment"] ?? "");
        $payment["month"] = billingMonth($_POST["month"] ?? "");
        $method = field($_POST["method"] ?? "");
        $reference = field($_POST["reference"] ?? "");
        if (!isset($methods[$method])) {
            throw new InvalidArgumentException("Select a payment method.");
        }
        if (mb_strlen($reference) > 100) {
            throw new InvalidArgumentException("The reference can have up to 100 characters.");
        }
        $payment["method"] = $method;
        $payment["reference"] = $reference === "" ? null : $reference;
    }
    return $payment;
}
