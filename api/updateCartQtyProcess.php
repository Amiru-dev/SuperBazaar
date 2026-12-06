<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$userId = (int) $_SESSION["u"]["id"];
$cartId = appPostInt("c");
$newQty = appPostInt("q");

if ($newQty <= 0) {
    echo "Invalid Quantity";
    exit();
}

try {
    $result = Database::transaction(function () use ($userId, $cartId, $newQty): string {
        $cart = Database::fetchOne(
            "SELECT `stock_stock_id` FROM `cart` WHERE `cart_id` = ? AND `user_id` = ?",
            [$cartId, $userId]
        );

        if (!$cart) {
            return "notfound";
        }

        // Lock the stock row first (same order as add-to-cart and checkout)
        // so a simultaneous checkout cannot leave this line above stock.
        $stock = Database::fetchOne(
            "SELECT `qty` FROM `stock` WHERE `stock_id` = ? FOR UPDATE",
            [(int) $cart["stock_stock_id"]]
        );

        if (!$stock) {
            return "notfound";
        }

        $lockedCart = Database::fetchOne(
            "SELECT `cart_qty`, `stock_stock_id` FROM `cart`
             WHERE `cart_id` = ? AND `user_id` = ? FOR UPDATE",
            [$cartId, $userId]
        );

        if (!$lockedCart || (int) $lockedCart["stock_stock_id"] !== (int) $cart["stock_stock_id"]) {
            return "notfound";
        }

        if ($newQty > (int) $stock["qty"]) {
            return "exceeded";
        }

        Database::iud(
            "UPDATE `cart` SET `cart_qty` = ? WHERE `cart_id` = ? AND `user_id` = ?",
            [$newQty, $cartId, $userId]
        );

        return "ok";
    });
} catch (Throwable $ex) {
    error_log("updateCartQty failed: " . $ex->getMessage());
    echo "Something went wrong. Please try again.";
    exit();
}

if ($result === "notfound") {
    echo "Cart Item not Found";
} elseif ($result === "exceeded") {
    echo "Product Quantity exceeded!";
} else {
    echo "Success";
}
