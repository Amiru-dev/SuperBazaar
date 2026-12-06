<?php

require_once __DIR__ . "/../includes/auth.php";

appRequirePost();

$username = appPost("u");
$password = appPost("p");
$remember = in_array(strtolower(appPost("r")), ["true", "on", "1", "yes"], true);

if ($username === "") {
    echo "Please Enter Your Username";
    exit();
}

if ($password === "") {
    echo "Please Enter Your Password";
    exit();
}

$limitKey = "login:" . appClientIp() . ":" . strtolower($username);

if (!appRateLimit($limitKey, 10, 900)) {
    echo "Too many sign-in attempts. Please wait 15 minutes and try again.";
    exit();
}

$user = Database::fetchOne(
    "SELECT * FROM `user` WHERE `username` = ? LIMIT 1",
    [$username]
);

if (!$user || !appVerifyPassword($password, (string) $user["password"], (int) $user["id"])) {
    echo "Invalid username or password";
    exit();
}

if ((int) $user["status"] !== 1) {
    echo "Inactive User";
    exit();
}

if ((int) $user["user_type_id"] !== 2) {
    echo "Please use the admin sign-in page";
    exit();
}

// Re-read in case a legacy plaintext password was upgraded during verify.
$user = Database::fetchOne("SELECT * FROM `user` WHERE `id` = ?", [(int) $user["id"]]);

if (!$user) {
    echo "Invalid username or password";
    exit();
}

appLoginUser($user, $remember);
echo "Success";
