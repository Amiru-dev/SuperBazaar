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

        $wishlist = Database::fetchOne(
            "SELECT `wishlist_id`, `wishlist_qty` FROM `wishlist`
             WHERE `user_id` = ? AND `stock_stock_id` = ? FOR UPDATE",
            [$userId, $stockId]
        );

        $newQty = $qty + ($wishlist ? (int) $wishlist["wishlist_qty"] : 0);

        if ($newQty > (int) $stock["qty"]) {
            return "exceeded";
        }

        if ($wishlist) {
            Database::iud(
                "UPDATE `wishlist` SET `wishlist_qty` = ? WHERE `wishlist_id` = ? AND `user_id` = ?",
                [$newQty, (int) $wishlist["wishlist_id"], $userId]
            );

            return "updated";
        }

        Database::iud(
            "INSERT INTO `wishlist` (`wishlist_qty`, `user_id`, `stock_stock_id`) VALUES (?, ?, ?)",
            [$qty, $userId, $stockId]
        );

        return "added";
    });
} catch (Throwable $ex) {
    error_log("addtoWishlist failed: " . $ex->getMessage());
    echo "Something went wrong. Please try again.";
    exit();
}

if ($result === "notfound") {
    echo "Your Stock is not Found";
} elseif ($result === "exceeded") {
    echo "Stock Quantity has been exceeded!";
} elseif ($result === "updated") {
    echo "Wishlist Item Updated Successfully";
} else {
    echo "Item Added to Wishlist Successfully";
}
