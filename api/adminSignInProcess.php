<?php

require_once __DIR__ . "/../includes/auth.php";

appRequirePost();

$username = appPost("u");
$password = appPost("p");

if ($username === "") {
    echo "Please Enter admin username";
    exit();
}

if ($password === "") {
    echo "Please Enter admin password";
    exit();
}

$limitKey = "admin-login:" . appClientIp() . ":" . strtolower($username);

if (!appRateLimit($limitKey, 8, 900)) {
    echo "Too many sign-in attempts. Please wait 15 minutes and try again.";
    exit();
}

$user = Database::fetchOne(
    "SELECT * FROM `user` WHERE `username` = ? AND `user_type_id` = 1 LIMIT 1",
    [$username]
);

if (!$user || !appVerifyPassword($password, (string) $user["password"], (int) $user["id"])) {
    echo "Invalid Username or Password";
    exit();
}

if ((int) $user["status"] !== 1) {
    echo "This admin account is inactive";
    exit();
}

// Re-read in case a legacy plaintext password was upgraded during verify.
$user = Database::fetchOne("SELECT * FROM `user` WHERE `id` = ?", [(int) $user["id"]]);

if (!$user) {
    echo "Invalid Username or Password";
    exit();
}

appLoginAdmin($user);
echo "Success";
