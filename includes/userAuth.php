<?php

require_once __DIR__ . "/auth.php";

if (!appCurrentUser()) {
    http_response_code(200);
    header("Content-Type: text/plain; charset=utf-8");
    echo "fail";
    exit();
}
