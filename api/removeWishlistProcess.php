<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$userId = (int) $_SESSION["u"]["id"];
$wishlistId = appPostInt("c");

Database::iud(
    "DELETE FROM `wishlist` WHERE `wishlist_id` = ? AND `user_id` = ?",
    [$wishlistId, $userId]
);

echo "Item Deleted Successfully";
