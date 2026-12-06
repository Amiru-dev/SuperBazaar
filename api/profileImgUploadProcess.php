<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";
require_once __DIR__ . "/../includes/uploadHelper.php";

appRequirePost();

$user = $_SESSION["u"];
$userId = (int) $user["id"];

if (!isset($_FILES["i"]) || $_FILES["i"]["error"] !== UPLOAD_ERR_OK) {
    echo "empty";
    exit();
}

$upload = saveUploadedImage("i", "assets/img/profileImg");

if (!$upload["ok"]) {
    echo $upload["error"];
    exit();
}

$newPath = $upload["path"];

$current = Database::fetchOne(
    "SELECT `img_path` FROM `user` WHERE `id` = ?",
    [$userId]
);

Database::iud(
    "UPDATE `user` SET `img_path` = ? WHERE `id` = ?",
    [$newPath, $userId]
);

if ($current && !empty($current["img_path"])) {
    $oldPath = (string) $current["img_path"];

    // Only delete files that live inside our profile image directory.
    if (strpos($oldPath, "assets/img/profileImg/") === 0) {
        $absolute = realpath(__DIR__ . "/../" . $oldPath);
        $base = realpath(__DIR__ . "/../assets/img/profileImg");

        if ($absolute !== false && $base !== false && strpos($absolute, $base) === 0 && is_file($absolute)) {
            unlink($absolute);
        }
    }
}

$_SESSION["u"]["img_path"] = $newPath;

echo $newPath;
