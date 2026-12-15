<?php

require_once __DIR__ . "/../Model/UserModel.php";

session_start();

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

    switch ($user["role"])
    {
        case "admin":
            header("Location: ../Admin/admin_dashboard.php");
            exit();

        case "teacher":
            header("Location: ../Teacher/teacher_dashboard.php");
            exit();

        case "student":
            header("Location: ../Student/student_dashboard.php");
            exit();

        case "accountant":
            header("Location: ../Accountant/accountant_dashboard.php");
            exit();

        default:
            session_destroy();
            header("Location: ../login.html?error=invalid");
            exit();
    }
}
else
{
    header("Location: ../login.html?error=invalid");
    exit();
}