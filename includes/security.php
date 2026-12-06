<?php

/**
 * Session, CSRF, rate limiting, input and password helpers.
 */

function appStartSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        ini_set("session.use_strict_mode", "1");
        ini_set("session.cookie_httponly", "1");
        ini_set("session.cookie_samesite", "Lax");

        $https = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
            || (($_SERVER["SERVER_PORT"] ?? "") == "443");

        session_set_cookie_params([
            "lifetime" => 0,
            "path" => "/",
            "domain" => "",
            "secure" => $https,
            "httponly" => true,
            "samesite" => "Lax",
        ]);

        session_start();
    }
}

function appDestroySession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), "", [
                "expires" => time() - 42000,
                "path" => $params["path"],
                "domain" => $params["domain"],
                "secure" => $params["secure"],
                "httponly" => $params["httponly"],
                "samesite" => $params["samesite"] ?? "Lax",
            ]);
        }

        session_destroy();
    }
}

function appCsrfToken(): string
{
    appStartSession();

    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function appCsrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(appCsrfToken()) . '">';
}

function appCsrfMeta(): string
{
    return '<meta name="csrf-token" content="' . e(appCsrfToken()) . '">';
}

/**
 * Reject cross-site POSTs. Session cookies are SameSite=Lax, and browsers
 * always send Origin (or at least Referer) for cross-site form/fetch POSTs,
 * so an attacker page cannot forge a state-changing request.
 *
 * If an explicit CSRF token is supplied (X-CSRF-Token or csrf_token), it is
 * validated as well. The PayHere server-to-server notification is exempt
 * because it is authenticated by its own md5 signature.
 */
function appEnforceCsrf(): void
{
    if (PHP_SAPI === "cli" || ($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
        return;
    }

    $script = basename(str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? ""));

    if ($script === "paymentNotify.php") {
        return;
    }

    $origin = trim((string) ($_SERVER["HTTP_ORIGIN"] ?? ""));
    $referer = trim((string) ($_SERVER["HTTP_REFERER"] ?? ""));
    $source = $origin !== "" ? $origin : $referer;

    if ($source !== "") {
        $sourceHost = strtolower((string) parse_url($source, PHP_URL_HOST));
        $requestHost = strtolower((string) ($_SERVER["HTTP_HOST"] ?? ""));
        $requestHost = preg_replace('/:\d+$/', "", $requestHost);

        if ($sourceHost === "" || $requestHost === "" || !hash_equals($requestHost, $sourceHost)) {
            http_response_code(403);
            header("Content-Type: text/plain; charset=utf-8");
            echo "Invalid request origin. Please reload the page and try again.";
            exit();
        }
    }

    appStartSession();

    $provided = $_POST["csrf_token"] ?? ($_SERVER["HTTP_X_CSRF_TOKEN"] ?? "");

    if ($provided !== "") {
        $expected = $_SESSION["csrf_token"] ?? "";

        if ($expected === "" || !is_string($provided) || !hash_equals($expected, $provided)) {
            http_response_code(403);
            header("Content-Type: text/plain; charset=utf-8");
            echo "Invalid request token. Please reload the page and try again.";
            exit();
        }
    }
}

function appRequirePost(): void
{
    if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
        http_response_code(405);
        header("Allow: POST");
        echo "Method Not Allowed";
        exit();
    }
}

function appPost(string $key, string $default = ""): string
{
    $value = $_POST[$key] ?? $default;

    return is_string($value) ? trim($value) : $default;
}

function appPostInt(string $key, int $default = 0): int
{
    if (!isset($_POST[$key]) || !is_scalar($_POST[$key])) {
        return $default;
    }

    return (int) $_POST[$key];
}

function appIsPost(): bool
{
    return ($_SERVER["REQUEST_METHOD"] ?? "GET") === "POST";
}

function appClientIp(): string
{
    return (string) ($_SERVER["REMOTE_ADDR"] ?? "unknown");
}

/**
 * Simple database-backed sliding-window limiter.
 */
function appRateLimit(string $key, int $maxAttempts, int $windowSeconds): bool
{
    $windowSeconds = max(1, $windowSeconds);

    Database::iud(
        "CREATE TABLE IF NOT EXISTS `rate_limit` (
            `rl_id` INT NOT NULL AUTO_INCREMENT,
            `rl_key` VARCHAR(191) NOT NULL,
            `rl_time` DATETIME NOT NULL,
            PRIMARY KEY (`rl_id`),
            KEY `idx_rate_key_time` (`rl_key`, `rl_time`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci"
    );

    Database::iud(
        "DELETE FROM `rate_limit` WHERE `rl_time` < (NOW() - INTERVAL " . $windowSeconds . " SECOND)"
    );

    $row = Database::fetchOne(
        "SELECT COUNT(*) AS `c` FROM `rate_limit` WHERE `rl_key` = ?",
        [$key]
    );

    if ((int) ($row["c"] ?? 0) >= $maxAttempts) {
        return false;
    }

    Database::iud(
        "INSERT INTO `rate_limit` (`rl_key`, `rl_time`) VALUES (?, NOW())",
        [$key]
    );

    return true;
}

function appHashPassword(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify a password. Legacy plaintext passwords are upgraded on the fly.
 */
function appVerifyPassword(string $input, string $stored, int $userId = 0): bool
{
    $isHash = preg_match('/^\$(2[aby]|argon2)/', $stored) === 1;

    if ($isHash) {
        return password_verify($input, $stored);
    }

    if (!hash_equals($stored, $input)) {
        return false;
    }

    if ($userId > 0) {
        Database::iud(
            "UPDATE `user` SET `password` = ? WHERE `id` = ?",
            [appHashPassword($input), $userId]
        );
    }

    return true;
}

function appJsonError(string $message, int $status = 400): void
{
    jsonResponse(["resp" => "error", "message" => $message], $status);
}
