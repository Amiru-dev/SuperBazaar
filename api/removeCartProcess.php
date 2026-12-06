<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$userId = (int) $_SESSION["u"]["id"];
$cartId = appPostInt("c");

Database::iud(
    "DELETE FROM `cart` WHERE `cart_id` = ? AND `user_id` = ?",
    [$cartId, $userId]
);

echo "Item Deleted Successfully";
