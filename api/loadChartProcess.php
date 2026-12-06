<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$report = appPostInt("report", 1);

$paidStatuses = "('paid', 'paid_unfulfilled')";

$queries = [
    1 => [
        "sql" => "SELECT `product`.`id`, `product`.`name`, SUM(`order_item`.`oi_qty`) AS `val`
                  FROM `order_item`
                  INNER JOIN `order_history` ON `order_item`.`order_history_ohid` = `order_history`.`ohid`
                  INNER JOIN `stock` ON `order_item`.`stock_stock_id` = `stock`.`stock_id`
                  INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
                  WHERE `order_history`.`status` IN {$paidStatuses}
                  GROUP BY `product`.`id`, `product`.`name`
                  ORDER BY `val` DESC LIMIT 6",
        "labelCol" => "name",
        "datasetLabel" => "Units Sold",
    ],
    2 => [
        "sql" => "SELECT `user`.`fname`, SUM(`order_history`.`amount`) AS `val`
                  FROM `order_history`
                  INNER JOIN `user` ON `order_history`.`user_id` = `user`.`id`
                  WHERE `order_history`.`status` IN {$paidStatuses}
                  GROUP BY `user`.`id`, `user`.`fname`
                  ORDER BY `val` DESC LIMIT 5",
        "labelCol" => "fname",
        "datasetLabel" => "Total Spent (LKR)",
    ],
    3 => [
        "sql" => "SELECT `product`.`name`, `stock`.`qty` AS `val`
                  FROM `stock`
                  INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
                  ORDER BY `stock`.`qty` ASC LIMIT 6",
        "labelCol" => "name",
        "datasetLabel" => "Stock Quantity",
    ],
    4 => [
        "sql" => "SELECT `product`.`name`, `stock`.`qty` AS `val`
                  FROM `stock`
                  INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
                  ORDER BY `stock`.`qty` DESC LIMIT 6",
        "labelCol" => "name",
        "datasetLabel" => "Stock Quantity",
    ],
];

if (!isset($queries[$report])) {
    $report = 1;
}

$cfg = $queries[$report];
$rows = Database::fetchAll($cfg["sql"]);

$labels = [];
$data = [];

foreach ($rows as $row) {
    $labels[] = $row[$cfg["labelCol"]];
    $data[] = $report === 2 ? (float) $row["val"] : (int) $row["val"];
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode([
    "labels" => $labels,
    "data" => $data,
    "datasetLabel" => $cfg["datasetLabel"],
]);
