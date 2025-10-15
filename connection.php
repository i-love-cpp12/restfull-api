<?php
declare(strict_types = 1);
require_once("error.php");
class Connection
{
    private mysqli $conn;

    public function __construct()
    {   
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $config = require("DB_config.php");
        try
        {
            $this->conn = new mysqli($config["host"], $config["username"], $config["password"], $config["name"]);
        }
        catch(mysqli_sql_exception $e)
        {
            error("Connection ERROR", $e->getMessage(), 500);
        }
    }
    public function __destruct()
    {
        $this->conn->close();
    }
    public function getStmt(string $query): bool|mysqli_stmt
    {
        try
        {
            return $this->conn->prepare($query);
        }
        catch(mysqli_sql_exception $e)
        {
            error("Connection|sql ERROR", $e->getMessage(), 500);
            return false;
        }
    }
    public function query(string $query): mysqli_result|bool
    {
        try
        {
            return mysqli_query($this->conn, $query);
        }
        catch(mysqli_sql_exception $e)
        {
            error("Connection|SQL ERROR", $e->getMessage(), 500);
            return false;
        }
    }
}