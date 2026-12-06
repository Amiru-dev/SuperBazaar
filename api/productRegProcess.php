<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";
require_once __DIR__ . "/../includes/uploadHelper.php";

appRequirePost();

$pname = appPost("pname");
$brand = appPostInt("brand");
$cat = appPostInt("cat");
$color = appPostInt("color");
$series = appPostInt("series");
$desc = appPost("desc");

if ($pname === "") {
    echo "Please Enter Your Product Name";
} elseif (strlen($pname) > 50) {
    echo "Your Product Name Should be less than 50 Characters";
} elseif ($desc === "") {
    echo "Please Enter Your Product Description";
} elseif (strlen($desc) > 500) {
    echo "Your Product Description Should be less than 500 Characters";
} elseif ($brand < 1 || $cat < 1 || $color < 1 || $series < 1) {
    echo "Please select a brand, category, color and series";
} elseif (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
    echo "Please Upload Your Product Image";
} else {
    $brandRow = Database::fetchOne("SELECT `brand_id` FROM `brand` WHERE `brand_id` = ?", [$brand]);
    $catRow = Database::fetchOne("SELECT `cat_id` FROM `category` WHERE `cat_id` = ?", [$cat]);
    $colorRow = Database::fetchOne("SELECT `color_id` FROM `color` WHERE `color_id` = ?", [$color]);
    $seriesRow = Database::fetchOne("SELECT `series_id` FROM `series` WHERE `series_id` = ?", [$series]);

    if (!$brandRow || !$catRow || !$colorRow || !$seriesRow) {
        echo "Please select a valid brand, category, color and series";
        exit();
    }

    $exists = Database::fetchOne(
        "SELECT `id` FROM `product` WHERE `name` = ? LIMIT 1",
        [$pname]
    );

    if ($exists) {
        echo "Product has been already registered";
        exit();
    }

    $upload = saveUploadedImage("image", "assets/img/productImg");

    if (!$upload["ok"]) {
        echo $upload["error"];
        exit();
    }

    $path = $upload["path"];

    try {
        Database::iud(
            "INSERT INTO `product`
                (`name`, `description`, `path`, `brand_brand_id`, `category_cat_id`, `color_color_id`, `series_series_id`)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$pname, $desc, $path, $brand, $cat, $color, $series]
        );

        echo "Success";
    } catch (Throwable $ex) {
        if (file_exists(__DIR__ . "/../" . $path)) {
            unlink(__DIR__ . "/../" . $path);
        }

        error_log("Product registration failed: " . $ex->getMessage());
        echo "Something went wrong. Please try again.";
    }
}
