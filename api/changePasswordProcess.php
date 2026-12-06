<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$user = $_SESSION["u"];
$userId = (int) $user["id"];
// Login trims password input, so normalize here too for consistency.
$current = trim((string) ($_POST["cp"] ?? ""));
$new = trim((string) ($_POST["np"] ?? ""));
$confirm = trim((string) ($_POST["np2"] ?? ""));

if (!appRateLimit("password:" . $userId, 10, 900)) {
    echo "Too many attempts. Please try again later.";
    exit();
}

if ($current === "" || $new === "" || $confirm === "") {
    echo "Please complete all password fields";
    exit();
}

if ($new !== $confirm) {
    echo "Passwords don't match";
    exit();
}

if (strlen($new) < 8) {
    echo "Your new Password must contain at least 8 characters";
    exit();
}

if (strlen($new) > 72) {
    echo "Your new Password is too long";
    exit();
}

$row = Database::fetchOne("SELECT `password` FROM `user` WHERE `id` = ?", [$userId]);

if (!$row || !appVerifyPassword($current, (string) $row["password"], $userId)) {
    echo "Your current password is incorrect";
    exit();
}

$newHash = appHashPassword($new);

Database::iud("UPDATE `user` SET `password` = ? WHERE `id` = ?", [$newHash, $userId]);

if (isset($_COOKIE[APP_REMEMBER_COOKIE])) {
    appSetRememberCookie($userId, $newHash);
}

echo "Success";
