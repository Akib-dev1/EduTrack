<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit();
}

session_unset();

session_destroy();

header("Location: ../login.html");

exit();
