<?php
declare(strict_types=1);
require_once("URL_controler.php");
header("Content-Type: application/json");

new URLControler($_SERVER["REQUEST_URI"], $_SERVER["REQUEST_METHOD"]);