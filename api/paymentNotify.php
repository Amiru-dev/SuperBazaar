<?php

/**
 * PayHere server-to-server notification endpoint.
 *
 * This is the only production path that can mark an order paid. It is
 * intentionally unauthenticated (PayHere cannot carry a session) and is
 * authenticated by the md5sig signature instead.
 */

require_once __DIR__ . "/../includes/connection.php";
require_once __DIR__ . "/../includes/payment.php";

if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
    http_response_code(405);
    exit("Method Not Allowed");
}

if (!paymentVerifyNotification($_POST)) {
    error_log("PayHere notification rejected: invalid signature for order " . ($_POST["order_id"] ?? "unknown"));
    http_response_code(400);
    exit("Invalid signature");
}

$orderId = (string) $_POST["order_id"];
$amount = (float) ($_POST["payhere_amount"] ?? 0);
$currency = (string) ($_POST["payhere_currency"] ?? "");
$statusCode = (string) ($_POST["status_code"] ?? "");
$paymentId = (string) ($_POST["payment_id"] ?? "");
$method = (string) ($_POST["method"] ?? "");

$order = Database::fetchOne(
    "SELECT `ohid`, `amount`, `currency`, `status` FROM `order_history` WHERE `order_id` = ?",
    [$orderId]
);

if (!$order) {
    http_response_code(400);
    exit("Order not found");
}

if (abs((float) $order["amount"] - $amount) > 0.01 || strtoupper((string) $order["currency"]) !== strtoupper($currency)) {
    error_log("PayHere notification amount mismatch for order {$orderId}");
    http_response_code(400);
    exit("Amount mismatch");
}

if ($statusCode === "2") {
    paymentFinalizeProduction($orderId, $paymentId, $method);
    echo "OK";
    exit();
}

if ($order["status"] === "pending") {
    $newStatus = match ($statusCode) {
        "-1" => "cancelled",
        "-2" => "failed",
        "-3" => "chargedback",
        default => "pending",
    };

    if ($newStatus !== "pending") {
        Database::iud(
            "UPDATE `order_history`
             SET `status` = ?, `payment_id` = ?, `payment_method` = ?, `updated_at` = NOW()
             WHERE `order_id` = ?",
            [$newStatus, $paymentId, $method, $orderId]
        );
    }
}

echo "OK";
