<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/payment.php";

appRequirePost();

$user = $_SESSION["u"];
$source = (isset($_POST["cart"]) && $_POST["cart"] === "true") ? "cart" : "buynow";
$stockId = appPostInt("stockId");
$qty = appPostInt("qty");

try {
    $collected = paymentCollectLines((int) $user["id"], $source, $stockId, $qty);
} catch (RuntimeException $ex) {
    $message = $ex->getMessage();

    if ($message === "out") {
        jsonResponse(["resp" => "out", "message" => "Out of Stock"]);
    }

    if ($message === "empty") {
        jsonResponse(["resp" => "empty", "message" => "Your cart is empty"]);
    }

    jsonResponse(["resp" => "error", "message" => $message]);
}

$subtotal = (float) $collected["subtotal"];
$total = paymentTotal($subtotal);
$orderId = paymentOrderId();
$currency = "LKR";

if (!paymentIsLocal()) {
    paymentExpirePendingOrders();
    paymentCreatePendingOrder(
        (int) $user["id"],
        $orderId,
        $source,
        $collected["lines"],
        $total,
        $currency
    );
} else {
    if (!isset($_SESSION["pending_payments"]) || !is_array($_SESSION["pending_payments"])) {
        $_SESSION["pending_payments"] = [];
    }

    $_SESSION["pending_payments"][$orderId] = [
        "source" => $source,
        "lines" => $collected["lines"],
        "amount" => $total,
        "created" => time(),
    ];

    // Keep only the five most recent local attempts.
    while (count($_SESSION["pending_payments"]) > 5) {
        array_shift($_SESSION["pending_payments"]);
    }
}

jsonResponse(paymentPayload($user, $orderId, $collected["items"], $total, $currency));
