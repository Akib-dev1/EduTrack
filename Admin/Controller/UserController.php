<?php

require_once __DIR__ . "/../../Controller/AuthController.php";
require_once __DIR__ . "/../Model/AdminUserModel.php";

checkAuth("admin");

$userModel = new AdminUserModel();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}


function sendJson($data, $status = 200)
{
    http_response_code($status);

    header("Content-Type: application/json");
    header("Cache-Control: no-store");

    echo json_encode($data, JSON_THROW_ON_ERROR);

    exit();
}


function redirectUsers($type, $message, $status = 422)
{
    if (($_GET["format"] ?? "") === "json") {
        $success = $type === "success";

        sendJson([
            "success" => $success,
            "message" => $message
        ], $success ? 200 : $status);
    }

    $_SESSION[$type] = $message;

    header("Location: admin_users.php");

    exit();
}


function getInput($name)
{
    $value = $_POST[$name] ?? "";

    return is_string($value) ? trim($value) : "";
}


function validateFullName($fullName)
{
    if ($fullName == "") {
        return "Full name is required.";
    }

    if (strlen($fullName) > 120) {
        return "Full name is too long.";
    }

    if (!preg_match("/^[A-Za-z]+(?:[ .'-][A-Za-z]+)*$/", $fullName)) {
        return "Enter a valid full name.";
    }

    return "";
}


function validatePhone($phone)
{
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        return "Enter a valid Bangladeshi phone number.";
    }

    return "";
}


function validateUsername($username)
{
    if (!preg_match("/^[A-Za-z0-9_]{4,20}$/", $username)) {
        return "Username must contain 4-20 letters, numbers or underscores.";
    }

    return "";
}

function validatePassword($password)
{
    if (!is_string($password) || strpos($password, "\0") !== false) {
        return "Invalid password.";
    }
    if (mb_strlen(trim($password)) < 6) {
        return "Password must be at least 6 characters.";
    }
    if (strlen($password) > 72) {
        return "Password cannot exceed 72 bytes.";
    }
    return "";
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        redirectUsers(
            "error",
            "Invalid request. Please refresh the page.",
            403
        );
    }

    $action = getInput("action");

    try {
        // CREATE USER

        if ($action === "create") {
            $fullName = getInput("fullName");
            $username = getInput("username");
            $phone = getInput("phone");
            $role = getInput("role");
            $status = getInput("status");

            $password = $_POST["password"] ?? "";

            $error = validateFullName($fullName);

            if ($error != "") {
                redirectUsers("error", $error);
            }

            $error = validateUsername($username);

            if ($error != "") {
                redirectUsers("error", $error);
            }

            $error = validatePhone($phone);

            if ($error != "") {
                redirectUsers("error", $error);
            }

            $allowedRoles = [
                "admin",
                "teacher",
                "student",
                "accountant"
            ];

            if (!in_array($role, $allowedRoles, true)) {
                redirectUsers("error", "Invalid user role.");
            }

            $error = validatePassword($password);
            if ($error !== "") {
                redirectUsers("error", $error);
            }

            if (!in_array($status, ["active", "inactive"], true)) {
                redirectUsers("error", "Invalid account status.");
            }

            if ($userModel->usernameExists($username)) {
                redirectUsers("error", "Username already exists.");
            }

            $isActive = ($status === "active") ? 1 : 0;

            $userModel->createUser(
                $fullName,
                $username,
                $phone,
                $role,
                $password,
                $isActive
            );

            redirectUsers(
                "success",
                "User created successfully."
            );
        }


        // VALIDATE USER ID

        if (in_array($action, ["edit", "activate", "deactivate", "delete"], true)) {
            $userId = filter_var(
                getInput("userId"),
                FILTER_VALIDATE_INT,
                ["options" => ["min_range" => 1]]
            );

            if (!$userId) {
                redirectUsers("error", "Invalid user ID.");
            }

            $user = $userModel->getUserById($userId);

            if (!$user) {
                redirectUsers("error", "User not found.");
            }
        }


        // EDIT USER

        if ($action === "edit") {
            $fullName = getInput("fullName");
            $phone = getInput("phone");
            $password = $_POST["password"] ?? "";

            $error = validateFullName($fullName);

            if ($error != "") {
                redirectUsers("error", $error);
            }

            $error = validatePhone($phone);

            if ($error != "") {
                redirectUsers("error", $error);
            }

            if ($password === "") {
                $userModel->updateUser($userId, $fullName, $phone);
            } else {
                $error = validatePassword($password);
                if ($error !== "") {
                    redirectUsers("error", $error);
                }
                $userModel->updateUserWithPassword($userId, $fullName, $phone, $password);
            }

            redirectUsers(
                "success",
                $password === "" ? "User updated successfully." : "User and password updated successfully."
            );
        }


        if ($action === "delete") {
            if ($userId === (int) $_SESSION["user_id"]) {
                redirectUsers("error", "You cannot delete your own account.");
            }

            $userModel->deleteUser($userId);
            redirectUsers("success", "User deleted successfully.");
        }

        // DEACTIVATE USER

        if ($action === "deactivate") {
            if ($userId === (int) $_SESSION["user_id"]) {
                redirectUsers(
                    "error",
                    "You cannot deactivate your own account."
                );
            }

            $userModel->updateUserStatus($userId, 0);

            redirectUsers(
                "success",
                "User deactivated successfully."
            );
        }


        // ACTIVATE USER

        if ($action === "activate") {
            $userModel->updateUserStatus($userId, 1);

            redirectUsers(
                "success",
                "User activated successfully."
            );
        }

        redirectUsers("error", "Invalid action.");
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1451) {
            redirectUsers("error", "This user has linked records. Deactivate the account to keep its history.", 409);
        }

        error_log($e->getMessage());

        if ($e->getCode() == 1062) {
            redirectUsers("error", "Username already exists.");
        }

        redirectUsers(
            "error",
            "Database operation failed.",
            500
        );
    }
}


// FETCH ALL USERS USING AJAX

if (
    $_SERVER["REQUEST_METHOD"] === "GET" &&
    ($_GET["format"] ?? "") === "json"
) {
    try {
        sendJson($userModel->getAllUsers());
    } catch (Throwable $e) {
        error_log($e->getMessage());

        sendJson([
            "success" => false,
            "message" => "Could not load users."
        ], 500);
    }
}

$success = $_SESSION["success"] ?? "";
$error = $_SESSION["error"] ?? "";

unset($_SESSION["success"]);
unset($_SESSION["error"]);
