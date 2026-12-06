<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$uid = appPostInt("u");

if ($uid < 1) {
    echo "Please Enter User Id";
    exit();
}

$user = Database::fetchOne(
    "SELECT `id`, `status` FROM `user` WHERE `id` = ? AND `user_type_id` = 2",
    [$uid]
);

if (!$user) {
    echo "Invalid User Id";
    exit();
}

$newStatus = (int) $user["status"] === 1 ? 0 : 1;

Database::iud(
    "UPDATE `user` SET `status` = ? WHERE `id` = ? AND `user_type_id` = 2",
    [$newStatus, $uid]
);

echo $newStatus === 1 ? "Active" : "Inactive";
