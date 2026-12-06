<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$brand = appPost("b");

if ($brand === "") {
    echo "Please Enter Your Brand Name";
} elseif (strlen($brand) > 20) {
    echo "Your Brand Name Should be less than 20 Letters";
} else {
    $exists = Database::fetchOne(
        "SELECT `brand_id` FROM `brand` WHERE `brand_name` = ? LIMIT 1",
        [$brand]
    );

    if ($exists) {
        echo "Your Brand Name Already Exists";
    } else {
        Database::iud("INSERT INTO `brand` (`brand_name`) VALUES (?)", [$brand]);
        echo "Success";
    }
}
