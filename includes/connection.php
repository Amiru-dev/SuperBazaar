<?php

require_once __DIR__ . "/../config.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database
{
    public static $connection;
    public static $affectedRows = 0;

    public static function setupConnection(): void
    {
        if (!isset(Database::$connection)) {
            Database::$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int) DB_PORT);
            Database::$connection->set_charset("utf8mb4");
        }
    }

    /**
     * Run a query, optionally with bound parameters. Returns a mysqli_result
     * for SELECT/SHOW queries and true for statements without a result set.
     */
    public static function search(string $q, array $params = [])
    {
        Database::setupConnection();

        if (empty($params)) {
            return Database::$connection->query($q);
        }

        $stmt = Database::$connection->prepare($q);
        Database::bindParams($stmt, $params);
        $stmt->execute();

        return $stmt->get_result();
    }

    /**
     * Run an INSERT/UPDATE/DELETE query, optionally with bound parameters.
     */
    public static function iud(string $q, array $params = []): bool
    {
        Database::setupConnection();

        if (empty($params)) {
            $ok = (bool) Database::$connection->query($q);
            Database::$affectedRows = (int) Database::$connection->affected_rows;

            return $ok;
        }

        $stmt = Database::$connection->prepare($q);
        Database::bindParams($stmt, $params);
        $ok = $stmt->execute();

        // mysqli::$affected_rows is unreliable for prepared statements, so
        // read it from the statement itself before it goes out of scope.
        Database::$affectedRows = (int) $stmt->affected_rows;

        return $ok;
    }

    public static function lastInsertId(): int
    {
        Database::setupConnection();

        return (int) Database::$connection->insert_id;
    }

    public static function fetchOne(string $q, array $params = []): ?array
    {
        $rs = Database::search($q, $params);

        if (!$rs instanceof mysqli_result) {
            return null;
        }

        $row = $rs->fetch_assoc();

        return $row === null ? null : $row;
    }

    public static function fetchAll(string $q, array $params = []): array
    {
        $rs = Database::search($q, $params);
        $rows = [];

        if (!$rs instanceof mysqli_result) {
            return $rows;
        }

        while ($row = $rs->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }

    public static function transaction(callable $fn)
    {
        Database::setupConnection();
        Database::$connection->begin_transaction();

        try {
            $result = $fn();
            Database::$connection->commit();

            return $result;
        } catch (Throwable $ex) {
            Database::$connection->rollback();
            throw $ex;
        }
    }

    private static function bindParams(mysqli_stmt $stmt, array $params): void
    {
        $types = "";

        foreach ($params as $value) {
            if (is_int($value)) {
                $types .= "i";
            } elseif (is_float($value)) {
                $types .= "d";
            } else {
                $types .= "s";
            }
        }

        $bind = [$types];

        foreach ($params as $key => $value) {
            $bind[] = &$params[$key];
        }

        $stmt->bind_param(...$bind);
    }
}

/**
 * Escape a value for safe HTML output.
 */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

/**
 * Human-readable category label used on product cards.
 */
function productCategoryLabel(int $categoryId): string
{
    $labels = [
        1 => "LAPTOP",
        2 => "ASUS ROG",
        3 => "APPLE PRODUCTS",
        4 => "CONSOLE & HANDHELD GAMING",
        5 => "DESKTOP WORKSTATIONS",
        6 => "GAMING DESKTOPS",
        7 => "BUDGET DESKTOP COMPUTERS",
        8 => "PROCESSORS",
        9 => "MOTHERBOARDS",
        10 => "MEMORY (RAM)",
        11 => "GRAPHIC CARDS",
        12 => "POWER SUPPLY",
        13 => "COOLING & LIGHTING",
        14 => "STORAGE",
        15 => "CASINGS",
        16 => "MONITORS",
        17 => "SPEAKERS & HEADPHONES",
        18 => "KEYBOARDS, MICE & GAMEPADS",
        19 => "GAMING CHAIRS",
    ];

    return $labels[$categoryId] ?? "";
}

function isApiRequest(): bool
{
    $script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
    $accept = $_SERVER["HTTP_ACCEPT"] ?? "";

    return strpos($script, "/api/") !== false || strpos($accept, "application/json") !== false;
}

function jsonResponse($data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data);
    exit();
}

set_exception_handler(function (Throwable $ex): void {
    error_log("Unhandled application error: " . $ex->getMessage() . " in " . $ex->getFile() . ":" . $ex->getLine());

    if (isApiRequest()) {
        jsonResponse(["resp" => "error", "message" => "Something went wrong. Please try again."], 500);
    }

    http_response_code(500);
    header("Content-Type: text/plain; charset=utf-8");
    echo "Something went wrong. Please try again.";
});

require_once __DIR__ . "/security.php";

if (PHP_SAPI !== "cli") {
    appStartSession();
    appEnforceCsrf();
}
