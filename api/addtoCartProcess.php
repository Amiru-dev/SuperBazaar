<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$userId = (int) $_SESSION["u"]["id"];
$stockId = appPostInt("s");
$qty = appPostInt("q");

if ($stockId < 1) {
    echo "Your Stock is not Found";
    exit();
}

if ($qty < 1) {
    echo "Minimum Quantity is 1";
    exit();
}

try {
    $result = Database::transaction(function () use ($userId, $stockId, $qty): string {
        $stock = Database::fetchOne(
            "SELECT `qty` FROM `stock` WHERE `stock_id` = ? FOR UPDATE",
            [$stockId]
        );

        if (!$stock) {
            return "notfound";
        }

        $cart = Database::fetchOne(
            "SELECT `cart_id`, `cart_qty` FROM `cart`
             WHERE `user_id` = ? AND `stock_stock_id` = ? FOR UPDATE",
            [$userId, $stockId]
        );

        $newQty = $qty + ($cart ? (int) $cart["cart_qty"] : 0);

        // Carts are not stock reservations. Only this user's existing cart is
        // checked here, so another customer can still add and buy the same item.
        if ($cart && (int) $cart["cart_qty"] >= (int) $stock["qty"]) {
            return "maxed";
        }

        if ($newQty > (int) $stock["qty"]) {
            return "exceeded";
        }

        if ($cart) {
            Database::iud(
                "UPDATE `cart` SET `cart_qty` = ? WHERE `cart_id` = ? AND `user_id` = ?",
                [$newQty, (int) $cart["cart_id"], $userId]
            );

            return "updated";
        }

        Database::iud(
            "INSERT INTO `cart` (`cart_qty`, `user_id`, `stock_stock_id`) VALUES (?, ?, ?)",
            [$qty, $userId, $stockId]
        );

        return "added";
    });
} catch (Throwable $ex) {
    error_log("addtoCart failed: " . $ex->getMessage());
    echo "Something went wrong. Please try again.";
    exit();
}

if ($result === "notfound") {
    echo "Your Stock is not Found";
} elseif ($result === "maxed") {
    echo "You already have all available stock in your cart.";
} elseif ($result === "exceeded") {
    echo "Stock Quantity has been exceeded!";
} elseif ($result === "updated") {
    echo "Cart Item Updated Successfully";
} else {
    echo "Item Added to Cart Successfully";
}
