<?php

/**
 * One-time (idempotent) migration for SuperBazaar.
 *
 * Run from the project root:
 *   C:\xampp\php\php.exe database\migrate.php
 */

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit("Not Found");
}

require_once __DIR__ . "/../includes/connection.php";

function columnExists(string $table, string $column): bool
{
    $row = Database::fetchOne(
        "SELECT COUNT(*) AS c
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
        [$table, $column]
    );

    return (int) ($row["c"] ?? 0) > 0;
}

function indexExists(string $table, string $index): bool
{
    $row = Database::fetchOne(
        "SELECT COUNT(*) AS c
         FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?",
        [$table, $index]
    );

    return (int) ($row["c"] ?? 0) > 0;
}

function columnType(string $table, string $column): string
{
    $row = Database::fetchOne(
        "SELECT DATA_TYPE FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
        [$table, $column]
    );

    return strtolower((string) ($row["DATA_TYPE"] ?? ""));
}

function out(string $message): void
{
    echo $message . PHP_EOL;
}

// ---------------------------------------------------------------------------
// user
// ---------------------------------------------------------------------------
Database::iud("ALTER TABLE `user` MODIFY `password` VARCHAR(255) NOT NULL");
out("user.password widened to VARCHAR(255)");

if (!columnExists("user", "v_code_expires")) {
    Database::iud("ALTER TABLE `user` ADD COLUMN `v_code_expires` DATETIME NULL AFTER `v_code`");
    out("user.v_code_expires added");
}

// ---------------------------------------------------------------------------
// order_history
// ---------------------------------------------------------------------------
$orderColumns = [
    "status" => "ENUM('pending','paid','failed','cancelled','chargedback','paid_unfulfilled') NOT NULL DEFAULT 'paid' AFTER `amount`",
    "currency" => "CHAR(3) NOT NULL DEFAULT 'LKR' AFTER `status`",
    "payment_id" => "VARCHAR(100) NULL AFTER `currency`",
    "payment_method" => "VARCHAR(50) NULL AFTER `payment_id`",
    "source" => "ENUM('cart','buynow') NOT NULL DEFAULT 'cart' AFTER `payment_method`",
    "updated_at" => "DATETIME NULL AFTER `source`",
];

foreach ($orderColumns as $column => $definition) {
    if (!columnExists("order_history", $column)) {
        Database::iud("ALTER TABLE `order_history` ADD COLUMN `{$column}` {$definition}");
        out("order_history.{$column} added");
    }
}

// Ensure existing rows have sane values.
Database::iud("UPDATE `order_history` SET `status` = 'paid' WHERE `status` IS NULL OR `status` = ''");
Database::iud("UPDATE `order_history` SET `currency` = 'LKR' WHERE `currency` IS NULL OR `currency` = ''");
Database::iud("UPDATE `order_history` SET `source` = 'cart' WHERE `source` IS NULL OR `source` = ''");

// Normalise order_id duplicates before the unique index.
$duplicates = Database::fetchAll(
    "SELECT `order_id`, COUNT(*) AS c FROM `order_history`
     GROUP BY `order_id` HAVING c > 1"
);

foreach ($duplicates as $duplicate) {
    $rows = Database::fetchAll(
        "SELECT `ohid` FROM `order_history` WHERE `order_id` = ? ORDER BY `ohid` ASC",
        [$duplicate["order_id"]]
    );
    $first = true;

    foreach ($rows as $row) {
        if ($first) {
            $first = false;
            continue;
        }

        Database::iud(
            "UPDATE `order_history` SET `order_id` = ? WHERE `ohid` = ?",
            [$duplicate["order_id"] . "-" . $row["ohid"], (int) $row["ohid"]]
        );
    }
}

if (!indexExists("order_history", "uq_order_id")) {
    Database::iud("ALTER TABLE `order_history` ADD UNIQUE KEY `uq_order_id` (`order_id`)");
    out("order_history.uq_order_id added");
}

// Convert legacy VARCHAR dates (including the broken `Y-m-d H-i-s` format).
if (columnType("order_history", "order_date") !== "datetime") {
    Database::iud("ALTER TABLE `order_history` ADD COLUMN `order_date_dt` DATETIME NULL");
    Database::iud(
        "UPDATE `order_history`
         SET `order_date_dt` = STR_TO_DATE(`order_date`, '%Y-%m-%d %H-%i-%s')"
    );
    Database::iud(
        "UPDATE `order_history`
         SET `order_date_dt` = CAST(`order_date` AS DATETIME)
         WHERE `order_date_dt` IS NULL"
    );
    Database::iud("UPDATE `order_history` SET `order_date_dt` = NOW() WHERE `order_date_dt` IS NULL");
    Database::iud("ALTER TABLE `order_history` DROP COLUMN `order_date`");
    Database::iud("ALTER TABLE `order_history` CHANGE `order_date_dt` `order_date` DATETIME NOT NULL");
    out("order_history.order_date converted to DATETIME");
}

// ---------------------------------------------------------------------------
// order_item
// ---------------------------------------------------------------------------
if (!columnExists("order_item", "unit_price")) {
    Database::iud("ALTER TABLE `order_item` ADD COLUMN `unit_price` DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER `oi_qty`");
    out("order_item.unit_price added");
}

if (!columnExists("order_item", "product_name")) {
    Database::iud("ALTER TABLE `order_item` ADD COLUMN `product_name` VARCHAR(100) NOT NULL DEFAULT '' AFTER `unit_price`");
    out("order_item.product_name added");
}

Database::iud(
    "UPDATE `order_item` oi
     INNER JOIN `stock` s ON oi.`stock_stock_id` = s.`stock_id`
     INNER JOIN `product` p ON s.`product_id` = p.`id`
     SET oi.`unit_price` = s.`price`, oi.`product_name` = p.`name`
     WHERE oi.`unit_price` = 0 OR oi.`product_name` = ''"
);
out("order_item price/name snapshots backfilled");

// ---------------------------------------------------------------------------
// stock: one row per product
// ---------------------------------------------------------------------------
$stockDuplicates = Database::fetchOne(
    "SELECT COUNT(*) AS c FROM (
        SELECT `product_id` FROM `stock` GROUP BY `product_id` HAVING COUNT(*) > 1
     ) d"
);

if ((int) ($stockDuplicates["c"] ?? 0) > 0) {
    out("WARNING: duplicate stock rows exist; resolve them before adding the unique index.");
} elseif (!indexExists("stock", "uq_stock_product")) {
    Database::iud("ALTER TABLE `stock` ADD UNIQUE KEY `uq_stock_product` (`product_id`)");
    out("stock.uq_stock_product added");
}

// ---------------------------------------------------------------------------
// cart / wishlist: one row per user + stock
// ---------------------------------------------------------------------------
Database::iud(
    "DELETE c1 FROM `cart` c1
     INNER JOIN `cart` c2
       ON c1.`user_id` = c2.`user_id`
      AND c1.`stock_stock_id` = c2.`stock_stock_id`
      AND c1.`cart_id` > c2.`cart_id`"
);

if (!indexExists("cart", "uq_cart_user_stock")) {
    Database::iud("ALTER TABLE `cart` ADD UNIQUE KEY `uq_cart_user_stock` (`user_id`, `stock_stock_id`)");
    out("cart.uq_cart_user_stock added");
}

Database::iud(
    "DELETE w1 FROM `wishlist` w1
     INNER JOIN `wishlist` w2
       ON w1.`user_id` = w2.`user_id`
      AND w1.`stock_stock_id` = w2.`stock_stock_id`
      AND w1.`wishlist_id` > w2.`wishlist_id`"
);

if (!indexExists("wishlist", "uq_wishlist_user_stock")) {
    Database::iud("ALTER TABLE `wishlist` ADD UNIQUE KEY `uq_wishlist_user_stock` (`user_id`, `stock_stock_id`)");
    out("wishlist.uq_wishlist_user_stock added");
}

// ---------------------------------------------------------------------------
// rate limiting
// ---------------------------------------------------------------------------
Database::iud(
    "CREATE TABLE IF NOT EXISTS `rate_limit` (
        `rl_id` INT NOT NULL AUTO_INCREMENT,
        `rl_key` VARCHAR(191) NOT NULL,
        `rl_time` DATETIME NOT NULL,
        PRIMARY KEY (`rl_id`),
        KEY `idx_rate_key_time` (`rl_key`, `rl_time`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci"
);
out("rate_limit table ready");

// ---------------------------------------------------------------------------
// hash any remaining plaintext passwords
// ---------------------------------------------------------------------------
$users = Database::fetchAll("SELECT `id`, `password` FROM `user`");
$rehashed = 0;

foreach ($users as $user) {
    $stored = (string) $user["password"];

    if (preg_match('/^\$(2[aby]|argon2)/', $stored) === 1) {
        continue;
    }

    Database::iud(
        "UPDATE `user` SET `password` = ? WHERE `id` = ?",
        [appHashPassword($stored), (int) $user["id"]]
    );
    $rehashed++;
}

out("Passwords hashed: {$rehashed}");
out("Migration complete.");
