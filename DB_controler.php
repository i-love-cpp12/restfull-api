<?php
declare(strict_types = 1);
require_once("connection.php");
require_once("error.php");
class DBControler
{
    public Connection $conn;

    public function __construct()
    {
        $this->conn = new Connection();
    }
    public function getAll(): array
    {
        $result = $this->conn->query("SELECT * FROM product;");

        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getById(string $productId): array
    {
        $stmt = $this->conn->getStmt("SELECT * FROM product WHERE product_id = ?;");
        try
        {
            $stmt->bind_param("s", $productId);

            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
        }
        catch(mysqli_sql_exception $e)
        {
            error("Connection|SQL ERROR", $e->getMessage(), 500);
        }

        if($result->num_rows === 0)
        {
            error("Product with id: `$productId` not found", "", 400);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function addProduct(array &$productInfo): void
    {
        $keys = [];
        $values = [];

        foreach($productInfo as $key => $val)
        {
            array_push($keys, $key);
            array_push($values, $val);
        }
        $fieldsCount = count($keys);

        $columns = implode(", ", $keys);
        $placeholders = implode(", ", array_fill(0, $fieldsCount, "?"));

        $sql = "INSERT INTO product ($columns) VALUES ($placeholders);";

        $stmt = $this->conn->getStmt($sql);

        $types = str_repeat("s", $fieldsCount);

        try
        {
            $stmt->bind_param($types, ...$values);
            $stmt->execute();
            $stmt->close();
        }
        catch(mysqli_sql_exception $e)
        {
            error("Something went wrong", $e->getMessage(), 500);
        }

    }
    public function changeProduct(array &$productInfo, string $productId): void
    {
        $this->getById($productId);
        $keys = [];
        $values = [];

        foreach($productInfo as $key => $val)
        {
            array_push($keys, $key);
            array_push($values, $val);
        }
        array_push($values, $productId);

        $placeholders = implode(" = ?, ", $keys) . " = ?";
        $types = str_repeat("s", count($values));

        $sql = "UPDATE product SET $placeholders WHERE product_id = ?;";
        $stmt = $this->conn->getStmt($sql);

        try
        {
            $stmt->bind_param($types, ...$values);
            $stmt->execute();
            $stmt->close();
        }
        catch(mysqli_sql_exception $e)
        {
            error("Connection|SQL ERROR", $e->getMessage(), 500);
        }
    }
    public function deleteProduct(string $productId): void
    {
        $this->getById($productId);

        $sql = "DELETE FROM product WHERE product_id = ?";
        $stmt = $this->conn->getStmt($sql);
        try
        {
            $stmt->bind_param("s", $productId);
            $stmt->execute();
            $stmt->close();
        }
        catch(mysqli_sql_exception $e)
        {
            error("Connection|SQL ERROR", "", 500);
        }
    }
}