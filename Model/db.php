<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "edutrack";

    protected $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $this->host,
                $this->user,
                $this->pass,
                $this->dbname
            );

            $this->conn->set_charset("utf8mb4");

            $this->conn->query("SET time_zone = '+06:00'");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());

            http_response_code(500);
            exit("Database connection failed.");
        }
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
