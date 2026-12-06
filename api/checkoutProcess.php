<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/payment.php";

appRequirePost();

$user = $_SESSION["u"];

if (!isset($_POST["payment"])) {
    jsonResponse(["resp" => "error", "message" => "Invalid payment data"]);
}

$payment = json_decode((string) $_POST["payment"], true);

if (!is_array($payment) || empty($payment["order_id"]) || !is_string($payment["order_id"])) {
    jsonResponse(["resp" => "error", "message" => "Invalid payment data"]);
}

$orderId = $payment["order_id"];

if (paymentIsLocal()) {
    $snapshot = $_SESSION["pending_payments"][$orderId] ?? null;

    if (!is_array($snapshot)) {
        jsonResponse([
            "resp" => "error",
            "message" => "Payment session expired. Please try again.",
        ]);
    }

    $source = $snapshot["source"] === "buynow" ? "buynow" : "cart";
    $lines = $snapshot["lines"];
    $amount = is_numeric($payment["amount"] ?? null)
        ? (float) $payment["amount"]
        : (float) $snapshot["amount"];

    // Local development may override buy-now stock/qty from the client.
    if ($source === "buynow" && isset($payment["stock_id"], $payment["qty"])) {
        try {
            $collected = paymentCollectLines(
                (int) $user["id"],
                "buynow",
                (int) $payment["stock_id"],
                (int) $payment["qty"]
            );
            $lines = $collected["lines"];
        } catch (RuntimeException $ex) {
            jsonResponse(["resp" => "error", "message" => $ex->getMessage()]);
        }
    }

    try {
        $orderHistoryId = paymentFinalizeLocal(
            (int) $user["id"],
            (string) $orderId,
            $amount,
            $source,
            $lines
        );

        unset($_SESSION["pending_payments"][$orderId]);

        jsonResponse(["resp" => "Success", "order_id" => $orderHistoryId]);
    } catch (RuntimeException $ex) {
        jsonResponse(["resp" => "error", "message" => $ex->getMessage()]);
    }
}

// Production: the client callback is read-only. Only paymentNotify.php may
// move a pending order to paid.
$order = Database::fetchOne(
    "SELECT `ohid`, `status` FROM `order_history` WHERE `order_id` = ? AND `user_id` = ?",
    [(string) $orderId, (int) $user["id"]]
);

if (!$order) {
    jsonResponse(["resp" => "error", "message" => "Order not found"]);
}

if ($order["status"] === "paid") {
    jsonResponse(["resp" => "Success", "order_id" => (int) $order["ohid"]]);
}

if ($order["status"] === "pending") {
    jsonResponse(["resp" => "Pending", "order_id" => (int) $order["ohid"]]);
}

if ($order["status"] === "paid_unfulfilled") {
    jsonResponse([
        "resp" => "Success",
        "order_id" => (int) $order["ohid"],
        "message" => "Payment received. Our team will contact you about stock availability.",
    ]);
}

jsonResponse(["resp" => "error", "message" => "Payment was not completed"]);
