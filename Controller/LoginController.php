<?php

require_once __DIR__ . "/../Model/UserModel.php";

session_start();

// Both a new login and an existing session use the same dashboard paths.
function getDashboard($role)
{
    switch ($role)
    {
        case "admin":
            return "Admin/admin_dashboard.php";
        case "teacher":
            return "Teacher/dashboard.html";
        case "student":
            return "Student/dashboard.html";
        case "accountant":
            return "Accountant/Dashboard.html";
        default:
            return null;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["checkSession"]))
{
    header("Content-Type: application/json");
    header("Cache-Control: no-store");
    $dashboard = null;

    if (!empty($_SESSION["logged_in"]) && !empty($_SESSION["user_id"]))
    {
        // The account may have been deactivated since the last login.
        $userModel = new UserModel();
        $user = $userModel->getUserById($_SESSION["user_id"]);

        if ($user && $user["is_active"] == 1)
        {
            $_SESSION["role"] = $user["role"];
            $dashboard = getDashboard($user["role"]);
        }
        else
        {
            session_unset();
            session_destroy();
        }
    }

    echo json_encode(["dashboard" => $dashboard]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST")
{
    header("Location: ../login.html");
    exit();
}

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

if (!is_string($username) || !is_string($password))
{
    header("Location: ../login.html?error=invalid");
    exit();
}

$username = trim($username);

if ($username == "" || $password == "")
{
    header("Location: ../login.html?error=empty");
    exit();
}

$userModel = new UserModel();

$user = $userModel->loginUser($username, $password);

if ($user)
{
    session_regenerate_id(true);

    $_SESSION["logged_in"] = true;
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role"] = $user["role"];

    $dashboard = getDashboard($user["role"]);

    if ($dashboard === null)
    {
        session_destroy();
        header("Location: ../login.html?error=invalid");
        exit();
    }

    header("Location: ../" . $dashboard);
    exit();
}
else
{
    header("Location: ../login.html?error=invalid");
    exit();
}
