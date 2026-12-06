<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$cat = appPost("c");

if ($cat === "") {
    echo "Please Enter Your Category";
} elseif (strlen($cat) > 30) {
    echo "Your Category Should be less than 30 Letters";
} else {
    $exists = Database::fetchOne(
        "SELECT `cat_id` FROM `category` WHERE `cat_name` = ? LIMIT 1",
        [$cat]
    );

    if ($exists) {
        echo "Your Category Already Exists";
    } else {
        Database::iud("INSERT INTO `category` (`cat_name`) VALUES (?)", [$cat]);
        echo "Success";
    }
}
