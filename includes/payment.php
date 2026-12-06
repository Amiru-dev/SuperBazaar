<?php

require_once __DIR__ . "/connection.php";

function paymentIsLocal(): bool
{
    // Fail closed: only an explicit APP_ENV=local enables the development
    // payment path. A missing or unknown environment is treated as production.
    return defined("APP_ENV") && strtolower((string) APP_ENV) === "local";
}

function paymentOrderId(): string
{
    return "SB" . date("YmdHis") . strtoupper(bin2hex(random_bytes(5)));
}

function paymentMoney(float $amount): string
{
    return number_format($amount, 2, ".", "");
}

function paymentHash(string $orderId, float $amount, string $currency = "LKR"): string
{
    return strtoupper(md5(
        PAYHERE_MERCHANT_ID .
        $orderId .
        paymentMoney($amount) .
        $currency .
        strtoupper(md5(PAYHERE_MERCHANT_SECRET))
    ));
}

function paymentNotifyHash(string $orderId, float $amount, string $currency, string $statusCode): string
{
    return strtoupper(md5(
        PAYHERE_MERCHANT_ID .
        $orderId .
        paymentMoney($amount) .
        $currency .
        $statusCode .
        strtoupper(md5(PAYHERE_MERCHANT_SECRET))
    ));
}

/**
 * Build authoritative line items from the database.
 *
 * @return array{lines: array<int, array{stock_id:int,qty:int,price:float,name:string}>, subtotal:float, items:string}
 */
function paymentCollectLines(int $userId, string $source, int $stockId = 0, int $qty = 0): array
{
    $rows = [];

    if ($source === "cart") {
        $rows = Database::fetchAll(
            "SELECT `cart`.`stock_stock_id` AS `stock_id`, `cart`.`cart_qty` AS `qty`,
                    `stock`.`price`, `stock`.`qty` AS `available`, `product`.`name`
             FROM `cart`
             INNER JOIN `stock` ON `cart`.`stock_stock_id` = `stock`.`stock_id`
             INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
             WHERE `cart`.`user_id` = ?
             ORDER BY `cart`.`cart_id` ASC",
            [$userId]
        );

        if (count($rows) === 0) {
            throw new RuntimeException("empty");
        }
    } else {
        if ($stockId < 1 || $qty < 1) {
            throw new RuntimeException("empty");
        }

        $row = Database::fetchOne(
            "SELECT `stock`.`stock_id`, ? AS `qty`, `stock`.`price`, `stock`.`qty` AS `available`, `product`.`name`
             FROM `stock`
             INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
             WHERE `stock`.`stock_id` = ?",
            [$qty, $stockId]
        );

        if (!$row) {
            throw new RuntimeException("Your Stock is not Found");
        }

        $rows[] = $row;
    }

    $merged = [];
    $subtotal = 0.0;

    foreach ($rows as $row) {
        $lineQty = (int) $row["qty"];
        $available = (int) $row["available"];
        $lineStockId = (int) $row["stock_id"];

        if ($lineQty < 1) {
            throw new RuntimeException("Minimum Quantity is 1");
        }

        if ($available < $lineQty) {
            throw new RuntimeException("out");
        }

        if (!isset($merged[$lineStockId])) {
            $merged[$lineStockId] = [
                "stock_id" => $lineStockId,
                "qty" => 0,
                "price" => (float) $row["price"],
                "name" => (string) $row["name"],
            ];
        }

        $merged[$lineStockId]["qty"] += $lineQty;
        $subtotal += ((float) $row["price"]) * $lineQty;
    }

    $lines = [];
    $names = [];

    foreach ($merged as $line) {
        $lines[] = $line;
        $names[] = $line["name"];
    }

    return [
        "lines" => $lines,
        "subtotal" => round($subtotal, 2),
        "items" => implode(", ", $names),
    ];
}

function paymentTotal(float $subtotal): float
{
    return round($subtotal + (float) DELIVERY_FEE, 2);
}

function paymentPayload(array $user, string $orderId, string $items, float $amount, string $currency = "LKR"): array
{
    $base = rtrim((string) APP_URL, "/");

    return [
        "sandbox" => (bool) PAYHERE_SANDBOX,
        // Server-controlled hint for the browser. Production always returns
        // false, so a tampered client cannot skip the gateway. In local mode
        // the client finalizes directly against the server-issued snapshot.
        "local" => paymentIsLocal(),
        "merchant_id" => PAYHERE_MERCHANT_ID,
        "first_name" => $user["fname"],
        "last_name" => $user["lname"],
        "email" => $user["email"],
        "phone" => $user["mobile"],
        "address" => trim(($user["no"] ?? "") . ", " . ($user["line_1"] ?? ""), ", "),
        "city" => $user["line_2"] ?? "",
        "country" => "Sri Lanka",
        "order_id" => $orderId,
        "items" => $items,
        "currency" => $currency,
        "amount" => paymentMoney($amount),
        "hash" => paymentHash($orderId, $amount, $currency),
        "return_url" => $base . "/orderHistory.php?payment=return",
        "cancel_url" => $base . "/cart.php?payment=cancelled",
        "notify_url" => $base . "/api/paymentNotify.php",
    ];
}

/**
 * Production: persist the exact order and price at payment initiation.
 */
function paymentCreatePendingOrder(
    int $userId,
    string $orderId,
    string $source,
    array $lines,
    float $amount,
    string $currency = "LKR"
): int {
    return Database::transaction(function () use ($userId, $orderId, $source, $lines, $amount, $currency): int {
        Database::iud(
            "INSERT INTO `order_history`
                (`order_id`, `order_date`, `amount`, `status`, `currency`, `user_id`, `source`, `updated_at`)
             VALUES (?, NOW(), ?, 'pending', ?, ?, ?, NOW())",
            [$orderId, $amount, $currency, $userId, $source]
        );

        $orderHistoryId = Database::lastInsertId();

        foreach ($lines as $line) {
            Database::iud(
                "INSERT INTO `order_item`
                    (`oi_qty`, `unit_price`, `product_name`, `order_history_ohid`, `stock_stock_id`)
                 VALUES (?, ?, ?, ?, ?)",
                [
                    (int) $line["qty"],
                    (float) $line["price"],
                    (string) $line["name"],
                    $orderHistoryId,
                    (int) $line["stock_id"],
                ]
            );
        }

        return $orderHistoryId;
    });
}

/**
 * Remove only the quantities that were purchased. If the customer added more
 * of the same item while a production payment was pending, those extra units
 * stay in the cart instead of being silently deleted.
 *
 * @param array<int, int> $purchasedQty stock_id => quantity
 */
function paymentClearPurchasedCart(int $userId, array $purchasedQty): void
{
    foreach ($purchasedQty as $stockId => $qty) {
        $qty = (int) $qty;

        if ($qty < 1) {
            continue;
        }

        $cart = Database::fetchOne(
            "SELECT `cart_id`, `cart_qty` FROM `cart`
             WHERE `user_id` = ? AND `stock_stock_id` = ?
             FOR UPDATE",
            [$userId, (int) $stockId]
        );

        if (!$cart) {
            continue;
        }

        $remaining = (int) $cart["cart_qty"] - $qty;

        if ($remaining > 0) {
            Database::iud(
                "UPDATE `cart` SET `cart_qty` = ? WHERE `cart_id` = ? AND `user_id` = ?",
                [$remaining, (int) $cart["cart_id"], $userId]
            );
        } else {
            Database::iud(
                "DELETE FROM `cart` WHERE `cart_id` = ? AND `user_id` = ?",
                [(int) $cart["cart_id"], $userId]
            );
        }
    }
}

/**
 * Local/development finalizer. The client may supply the amount and, for
 * buy-now, qty/stock id, but the product price and stock are still checked
 * against the database so development data cannot be corrupted.
 */
function paymentFinalizeLocal(
    int $userId,
    string $orderId,
    float $clientAmount,
    string $source,
    array $lines
): int {
    if (
        $orderId === ""
        || !is_finite($clientAmount)
        || $clientAmount <= 0
        || $clientAmount > 9999999999.99 // DECIMAL(12,2) upper bound
    ) {
        throw new RuntimeException("Invalid payment data");
    }

    foreach ($lines as &$line) {
        $stock = Database::fetchOne(
            "SELECT `price`, `qty` FROM `stock` WHERE `stock_id` = ?",
            [(int) $line["stock_id"]]
        );

        if (!$stock) {
            throw new RuntimeException("Your Stock is not Found");
        }

        if ((int) $line["qty"] < 1 || (int) $line["qty"] > (int) $stock["qty"]) {
            throw new RuntimeException("Stock Quantity has been exceeded!");
        }

        $line["price"] = (float) $stock["price"];
    }
    unset($line);

    // Lock/update stock rows in a stable order so two different carts that
    // contain the same products cannot deadlock each other.
    usort($lines, function (array $a, array $b): int {
        return (int) $a["stock_id"] <=> (int) $b["stock_id"];
    });

    return Database::transaction(function () use ($userId, $orderId, $clientAmount, $source, $lines): int {
        Database::iud(
            "INSERT INTO `order_history`
                (`order_id`, `order_date`, `amount`, `status`, `currency`, `user_id`, `source`, `updated_at`)
             VALUES (?, NOW(), ?, 'paid', 'LKR', ?, ?, NOW())",
            [$orderId, $clientAmount, $userId, $source]
        );

        $orderHistoryId = Database::lastInsertId();

        foreach ($lines as $line) {
            Database::iud(
                "INSERT INTO `order_item`
                    (`oi_qty`, `unit_price`, `product_name`, `order_history_ohid`, `stock_stock_id`)
                 VALUES (?, ?, ?, ?, ?)",
                [
                    (int) $line["qty"],
                    (float) $line["price"],
                    (string) $line["name"],
                    $orderHistoryId,
                    (int) $line["stock_id"],
                ]
            );

            Database::iud(
                "UPDATE `stock` SET `qty` = `qty` - ? WHERE `stock_id` = ? AND `qty` >= ?",
                [(int) $line["qty"], (int) $line["stock_id"], (int) $line["qty"]]
            );

            if (Database::$affectedRows !== 1) {
                throw new RuntimeException("Stock Quantity has been exceeded!");
            }
        }

        if ($source === "cart") {
            $purchasedQty = [];

            foreach ($lines as $line) {
                $stockId = (int) $line["stock_id"];
                $purchasedQty[$stockId] = ($purchasedQty[$stockId] ?? 0) + (int) $line["qty"];
            }

            paymentClearPurchasedCart($userId, $purchasedQty);
        }

        return $orderHistoryId;
    });
}

/**
 * Production finalizer, called only after a verified PayHere notification.
 */
function paymentFinalizeProduction(string $orderId, string $paymentId = "", string $method = ""): array
{
    $order = Database::fetchOne(
        "SELECT * FROM `order_history` WHERE `order_id` = ?",
        [$orderId]
    );

    if (!$order) {
        throw new RuntimeException("Order not found");
    }

    if ($order["status"] === "paid") {
        return ["ohid" => (int) $order["ohid"], "status" => "paid"];
    }

    if ($order["status"] === "paid_unfulfilled") {
        return ["ohid" => (int) $order["ohid"], "status" => "paid_unfulfilled"];
    }

    $items = Database::fetchAll(
        "SELECT * FROM `order_item` WHERE `order_history_ohid` = ?
         ORDER BY `stock_stock_id` ASC",
        [(int) $order["ohid"]]
    );

    try {
        $ohid = Database::transaction(function () use ($order, $items, $paymentId, $method): int {
            $locked = Database::fetchOne(
                "SELECT * FROM `order_history` WHERE `ohid` = ? FOR UPDATE",
                [(int) $order["ohid"]]
            );

            if (!$locked) {
                throw new RuntimeException("Order not found");
            }

            // A concurrent notification may have finalized this order while
            // we waited for the row lock. Never decrement stock twice.
            if ($locked["status"] === "paid" || $locked["status"] === "paid_unfulfilled") {
                return (int) $locked["ohid"];
            }

            foreach ($items as $item) {
                Database::iud(
                    "UPDATE `stock` SET `qty` = `qty` - ? WHERE `stock_id` = ? AND `qty` >= ?",
                    [(int) $item["oi_qty"], (int) $item["stock_stock_id"], (int) $item["oi_qty"]]
                );

                if (Database::$affectedRows !== 1) {
                    throw new RuntimeException("Insufficient stock");
                }
            }

            Database::iud(
                "UPDATE `order_history`
                 SET `status` = 'paid', `payment_id` = ?, `payment_method` = ?, `updated_at` = NOW()
                 WHERE `ohid` = ?",
                [$paymentId, $method, (int) $locked["ohid"]]
            );

            if ($locked["source"] === "cart") {
                $purchasedQty = [];

                foreach ($items as $item) {
                    $stockId = (int) $item["stock_stock_id"];
                    $purchasedQty[$stockId] = ($purchasedQty[$stockId] ?? 0) + (int) $item["oi_qty"];
                }

                paymentClearPurchasedCart((int) $locked["user_id"], $purchasedQty);
            }

            return (int) $locked["ohid"];
        });

        return ["ohid" => $ohid, "status" => "paid"];
    } catch (RuntimeException $ex) {
        if ($ex->getMessage() === "Insufficient stock") {
            // Only downgrade an order that is still pending. A concurrent
            // duplicate notification may have already paid it, and that
            // result must not be overwritten.
            Database::iud(
                "UPDATE `order_history`
                 SET `status` = 'paid_unfulfilled', `payment_id` = ?, `payment_method` = ?, `updated_at` = NOW()
                 WHERE `order_id` = ? AND `status` = 'pending'",
                [$paymentId, $method, $orderId]
            );

            $current = Database::fetchOne(
                "SELECT `status` FROM `order_history` WHERE `order_id` = ?",
                [$orderId]
            );

            return [
                "ohid" => (int) $order["ohid"],
                "status" => (string) ($current["status"] ?? "paid_unfulfilled"),
            ];
        }

        throw $ex;
    }
}

function paymentVerifyNotification(array $post): bool
{
    $merchantId = (string) ($post["merchant_id"] ?? "");
    $orderId = (string) ($post["order_id"] ?? "");
    $amount = (float) ($post["payhere_amount"] ?? 0);
    $currency = (string) ($post["payhere_currency"] ?? "");
    $statusCode = (string) ($post["status_code"] ?? "");
    $signature = strtoupper((string) ($post["md5sig"] ?? ""));

    if ($merchantId !== (string) PAYHERE_MERCHANT_ID || $orderId === "" || $statusCode === "") {
        return false;
    }

    $expected = paymentNotifyHash($orderId, $amount, $currency, $statusCode);

    return $signature !== "" && hash_equals($expected, $signature);
}

function paymentExpirePendingOrders(): void
{
    Database::iud(
        "UPDATE `order_history`
         SET `status` = 'cancelled', `updated_at` = NOW()
         WHERE `status` = 'pending' AND `order_date` < (NOW() - INTERVAL 24 HOUR)"
    );
}
