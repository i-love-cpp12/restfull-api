<?php
declare(strict_types = 1);
require_once("DB_controler.php");
require_once("error.php");
class URLControler
{
    private string $method;
    private array $urlParams;
    private DBControler $dbControl;
    public function __construct(string $url, string $method)
    {
        $this->urlParams = explode("/", $url);

        $this->dbControl = new DBControler();

        $this->method = strtoupper($method);

        header("Content-Type: application/json");

        switch($this->method)
        {
            case "GET":
                $this->get();
            break;
            case "POST":
                $this->post();
            break;
            case "PUT":
                $this->put();
            break;
            case "PATCH":
                $this->patch();
            break;
            case "DELETE":
                $this->delete();
            break;
            default:
                error("Method: $this->method is invalid", "", 400);
            break;
        }
        
    }
    private function get(): void
    {
        if(isset($this->urlParams[1]) && (!isset($this->urlParams[2]) || $this->urlParams[2] === ""))
        {
            echo json_encode($this->dbControl->getAll());
        }
        else if(isset($this->urlParams[1]) && isset($this->urlParams[2]))
        {
            $result = $this->dbControl->getById($this->urlParams[2]);
            echo json_encode($result);
        }
        else
        {
            error("Invalid request", "", 400);
        }
    }
    private function post(): void
    {
        if(isset($this->urlParams[1]) && (!isset($this->urlParams[2]) || $this->urlParams[2] === ""))
        {
            $data = json_decode(file_get_contents("php://input"), true);
            $this->dbControl->addProduct($data);
        }
        else
        {
            error("Invalid request", "", 400);
        }
    }
    private function put(): void
    {
        if(isset($this->urlParams[1]) && isset($this->urlParams[2]) && $this->urlParams[2] != "")
        {
            $data = json_decode(file_get_contents("php://input"), true);
            $this->dbControl->changeProduct($data, $this->urlParams[2]);
        }
        else
        {
            error("Invalid request", "", 400);
        }
    }
    private function patch(): void
    {
        $this->put();
    }
    private function delete(): void
    {
        if(isset($this->urlParams[1]) && isset($this->urlParams[2]) && $this->urlParams[2] != "")
        {
            $this->dbControl->deleteProduct($this->urlParams[2]);
        }
        else
        {
            error("Invalid request", "", 400);
        }
    }
}