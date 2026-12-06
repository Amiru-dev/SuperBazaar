<?php

require_once __DIR__ . "/auth.php";

if (!appCurrentAdmin()) {
    http_response_code(200);
    header("Content-Type: text/plain; charset=utf-8");
    echo "Unauthorized";
    exit();
}
