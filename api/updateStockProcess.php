<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$productId = appPostInt("p");
$qty = appPostInt("q");
$priceRaw = appPost("up");

if ($productId < 1) {
    echo "Please select a product";
    exit();
}

if ($qty < 1) {
    echo "Please Enter a valid Quantity";
    exit();
}

if ($priceRaw === "" || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
    echo "Please Enter a valid Unit Price";
    exit();
}

$price = round((float) $priceRaw, 2);

$product = Database::fetchOne(
    "SELECT `id` FROM `product` WHERE `id` = ?",
    [$productId]
);

if (!$product) {
    echo "Product not found";
    exit();
}

$created = Database::transaction(function () use ($productId, $qty, $price): bool {
    $stock = Database::fetchOne(
        "SELECT `stock_id`, `qty` FROM `stock` WHERE `product_id` = ? FOR UPDATE",
        [$productId]
    );

    if ($stock) {
        Database::iud(
            "UPDATE `stock` SET `qty` = ?, `price` = ? WHERE `stock_id` = ?",
            [(int) $stock["qty"] + $qty, $price, (int) $stock["stock_id"]]
        );

        return false;
    }

    Database::iud(
        "INSERT INTO `stock` (`price`, `qty`, `product_id`) VALUES (?, ?, ?)",
        [$price, $qty, $productId]
    );

    return true;
});

echo $created ? "New Stock Added Successfully" : "Stock Updated Successfully";
