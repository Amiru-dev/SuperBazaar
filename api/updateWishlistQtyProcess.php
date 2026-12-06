<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$userId = (int) $_SESSION["u"]["id"];
$wishlistId = appPostInt("c");
$newQty = appPostInt("q");

if ($newQty <= 0) {
    echo "Invalid Quantity";
    exit();
}

try {
    $result = Database::transaction(function () use ($userId, $wishlistId, $newQty): string {
        $wishlist = Database::fetchOne(
            "SELECT `stock_stock_id` FROM `wishlist` WHERE `wishlist_id` = ? AND `user_id` = ?",
            [$wishlistId, $userId]
        );

        if (!$wishlist) {
            return "notfound";
        }

        // Lock the stock row first (same order as add-to-wishlist) so a
        // simultaneous checkout cannot leave this line above stock.
        $stock = Database::fetchOne(
            "SELECT `qty` FROM `stock` WHERE `stock_id` = ? FOR UPDATE",
            [(int) $wishlist["stock_stock_id"]]
        );

        if (!$stock) {
            return "notfound";
        }

        $lockedWishlist = Database::fetchOne(
            "SELECT `wishlist_qty`, `stock_stock_id` FROM `wishlist`
             WHERE `wishlist_id` = ? AND `user_id` = ? FOR UPDATE",
            [$wishlistId, $userId]
        );

        if (
            !$lockedWishlist
            || (int) $lockedWishlist["stock_stock_id"] !== (int) $wishlist["stock_stock_id"]
        ) {
            return "notfound";
        }

        if ($newQty > (int) $stock["qty"]) {
            return "exceeded";
        }

        Database::iud(
            "UPDATE `wishlist` SET `wishlist_qty` = ? WHERE `wishlist_id` = ? AND `user_id` = ?",
            [$newQty, $wishlistId, $userId]
        );

        return "ok";
    });
} catch (Throwable $ex) {
    error_log("updateWishlistQty failed: " . $ex->getMessage());
    echo "Something went wrong. Please try again.";
    exit();
}

if ($result === "notfound") {
    echo "Wishlist Item not Found";
} elseif ($result === "exceeded") {
    echo "Product Quantity exceeded!";
} else {
    echo "Success";
}
