<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$series = appPost("s");

if ($series === "") {
    echo "Please Enter Your Series Name";
} elseif (strlen($series) > 20) {
    echo "Your Series Name Should be less than 20 Letters";
} else {
    $exists = Database::fetchOne(
        "SELECT `series_id` FROM `series` WHERE `series_name` = ? LIMIT 1",
        [$series]
    );

    if ($exists) {
        echo "Your Series Name Already Exists";
    } else {
        Database::iud("INSERT INTO `series` (`series_name`) VALUES (?)", [$series]);
        echo "Success";
    }
}
