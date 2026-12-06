<?php

require_once __DIR__ . "/connection.php";

const APP_REMEMBER_COOKIE = "sb_remember";

function appUserSessionData(array $row): array
{
    return [
        "id" => (int) $row["id"],
        "fname" => $row["fname"],
        "lname" => $row["lname"],
        "email" => $row["email"],
        "mobile" => $row["mobile"],
        "username" => $row["username"],
        "user_type_id" => (int) $row["user_type_id"],
        "no" => $row["no"],
        "line_1" => $row["line_1"],
        "line_2" => $row["line_2"],
        "img_path" => $row["img_path"],
        "status" => (int) $row["status"],
    ];
}

function appSetRememberCookie(int $userId, string $passwordHash, int $days = 30): void
{
    $expires = time() + ($days * 86400);
    $signature = hash_hmac(
        "sha256",
        $userId . "|" . $expires . "|" . $passwordHash,
        APP_KEY
    );
    $value = base64_encode($userId . "|" . $expires . "|" . $signature);

    setcookie(APP_REMEMBER_COOKIE, $value, [
        "expires" => $expires,
        "path" => "/",
        "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"),
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function appClearRememberCookie(): void
{
    if (isset($_COOKIE[APP_REMEMBER_COOKIE])) {
        setcookie(APP_REMEMBER_COOKIE, "", [
            "expires" => time() - 3600,
            "path" => "/",
            "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"),
            "httponly" => true,
            "samesite" => "Lax",
        ]);
        unset($_COOKIE[APP_REMEMBER_COOKIE]);
    }
}

function appTryRememberLogin(): void
{
    if (isset($_SESSION["u"]) || empty($_COOKIE[APP_REMEMBER_COOKIE])) {
        return;
    }

    $raw = base64_decode((string) $_COOKIE[APP_REMEMBER_COOKIE], true);

    if ($raw === false) {
        appClearRememberCookie();
        return;
    }

    $parts = explode("|", $raw);

    if (count($parts) !== 3) {
        appClearRememberCookie();
        return;
    }

    [$userId, $expires, $signature] = $parts;
    $userId = (int) $userId;
    $expires = (int) $expires;

    if ($userId < 1 || $expires < time()) {
        appClearRememberCookie();
        return;
    }

    $row = Database::fetchOne("SELECT * FROM `user` WHERE `id` = ?", [$userId]);

    if (!$row || (int) $row["status"] !== 1) {
        appClearRememberCookie();
        return;
    }

    $expected = hash_hmac(
        "sha256",
        $userId . "|" . $expires . "|" . $row["password"],
        APP_KEY
    );

    if (!hash_equals($expected, $signature)) {
        appClearRememberCookie();
        return;
    }

    session_regenerate_id(true);
    $_SESSION["u"] = appUserSessionData($row);
    appSetRememberCookie($userId, $row["password"]);
}

function appLoginUser(array $row, bool $remember): void
{
    session_regenerate_id(true);
    $_SESSION["u"] = appUserSessionData($row);

    if ($remember) {
        appSetRememberCookie((int) $row["id"], $row["password"]);
    } else {
        appClearRememberCookie();
    }
}

function appLoginAdmin(array $row): void
{
    session_regenerate_id(true);
    $_SESSION["a"] = appUserSessionData($row);
}

function appLogoutUser(): void
{
    appClearRememberCookie();
    unset($_SESSION["u"]);
    appDestroySession();
}

function appLogoutAdmin(): void
{
    unset($_SESSION["a"]);
    appDestroySession();
}

function appCurrentUser(): ?array
{
    appStartSession();
    appTryRememberLogin();

    if (empty($_SESSION["u"]["id"])) {
        return null;
    }

    $row = Database::fetchOne(
        "SELECT * FROM `user` WHERE `id` = ? AND `user_type_id` = 2 AND `status` = 1",
        [(int) $_SESSION["u"]["id"]]
    );

    if (!$row) {
        unset($_SESSION["u"]);
        appClearRememberCookie();
        return null;
    }

    $_SESSION["u"] = appUserSessionData($row);

    return $_SESSION["u"];
}

function appCurrentAdmin(): ?array
{
    appStartSession();

    if (empty($_SESSION["a"]["id"])) {
        return null;
    }

    $row = Database::fetchOne(
        "SELECT * FROM `user` WHERE `id` = ? AND `user_type_id` = 1 AND `status` = 1",
        [(int) $_SESSION["a"]["id"]]
    );

    if (!$row) {
        unset($_SESSION["a"]);
        return null;
    }

    $_SESSION["a"] = appUserSessionData($row);

    return $_SESSION["a"];
}
