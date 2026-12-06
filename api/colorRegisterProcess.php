<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$color = appPost("c");

if ($color === "") {
    echo "Please Enter Your Color";
} elseif (strlen($color) > 20) {
    echo "Your Color Should be less than 20 Letters";
} else {
    $exists = Database::fetchOne(
        "SELECT `color_id` FROM `color` WHERE `color_name` = ? LIMIT 1",
        [$color]
    );

    if ($exists) {
        echo "Your Color Already Exists";
    } else {
        Database::iud("INSERT INTO `color` (`color_name`) VALUES (?)", [$color]);
        echo "Success";
    }
}
