<?php

require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$vcode = appPost("vcode");
// Login trims password input, so normalize here too or a password with
// leading/trailing spaces could be set but never used.
$password = trim((string) ($_POST["np"] ?? ""));
$confirm = trim((string) ($_POST["np2"] ?? ""));

if ($vcode === "") {
    echo "nofound";
    exit();
}

if ($password !== $confirm) {
    echo "nomatch";
    exit();
}

if (strlen($password) < 8) {
    echo "Your Password must contain at least 8 characters";
    exit();
}

if (strlen($password) > 72) {
    echo "Your Password is too long";
    exit();
}

if (!appRateLimit("reset:" . appClientIp(), 10, 3600)) {
    echo "Too many attempts. Please request a new reset link.";
    exit();
}

$tokenHash = hash("sha256", $vcode);

$user = Database::fetchOne(
    "SELECT `id` FROM `user`
     WHERE `v_code` = ? AND `v_code_expires` IS NOT NULL AND `v_code_expires` > NOW()
     LIMIT 1",
    [$tokenHash]
);

if (!$user) {
    echo "nofound";
    exit();
}

Database::iud(
    "UPDATE `user`
     SET `password` = ?, `v_code` = NULL, `v_code_expires` = NULL
     WHERE `id` = ?",
    [appHashPassword($password), (int) $user["id"]]
);

echo "success";
