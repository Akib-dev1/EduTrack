<?php

require_once __DIR__ . "/../Model/UserModel.php";

if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}

function checkAuth($requiredRole)
{
    if (empty($_SESSION["logged_in"]) ||
        empty($_SESSION["user_id"]))
    {
        header("Location: ../login.html?error=unauthorized");
        exit();
    }

    $userModel = new UserModel();

    $user = $userModel->getUserById($_SESSION["user_id"]);

    if (!$user || $user["is_active"] != 1)
    {
        session_unset();
        session_destroy();

        header("Location: ../login.html?error=unauthorized");
        exit();
    }

    if ($user["role"] !== $requiredRole)
    {
        http_response_code(403);
        exit("Access denied.");
    }

    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["role"] = $user["role"];
}