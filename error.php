<?php
declare(strict_types = 1);

function error(string $errorName, string $errorMsg, int $responseCode): void
{
    header("Content-Type: application/json");
    http_response_code($responseCode);
    echo(
        json_encode([
            "error" => $errorName,
            "details" => $errorMsg
        ])
    );
    exit();
}