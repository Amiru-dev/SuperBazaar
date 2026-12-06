<?php

require_once __DIR__ . "/includes/userPageAuth.php";
require_once __DIR__ . "/includes/connection.php";

if (isset($_SESSION["u"])) {

    $user = $_SESSION["u"];

    ?>

    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Order History | SuperBazaar</title>
        <link rel="icon" href="assets/img/logo.svg">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/style.css">
        <style>
            footer {
                flex-shrink: 0;
            }
        </style>
    </head>

    <body>
        <!-- NavBar -->
        <?php include __DIR__ . "/includes/navBar.php" ?>
        <!-- NavBar -->

        <div class="container mt-5">
            <div class="row">

                <?php
                $orders = Database::fetchAll(
                    "SELECT * FROM `order_history` WHERE `user_id` = ? ORDER BY `order_date` DESC",
                    [(int) $user["id"]]
                );

                if (count($orders) > 0) {
                    // not empty
                    ?>

                    <!-- row start -->
                    <div class="mt-4 mb-3">
                        <h2>Order History</h2>
                    </div>

                    <?php
                    foreach ($orders as $d) {
                        $items = Database::fetchAll(
                            "SELECT `oi_qty`, `unit_price`, `product_name`
                             FROM `order_item` WHERE `order_history_ohid` = ?",
                            [(int) $d["ohid"]]
                        );
                        $status = (string) ($d["status"] ?? "paid");
                        ?>

                        <!-- order history card -->
                        <div class="p-3 border border-3 rounded-3 bg-body-tertiary mb-5">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5>Order ID : <span class="text-info">#<?php echo e($d["order_id"]) ?></span> </h5>
                                    <p><?php echo e($d["order_date"]) ?></p>
                                </div>
                                <div>
                                    <span class="badge text-bg-<?php echo $status === "paid" ? "success" : ($status === "pending" ? "warning" : "secondary"); ?>">
                                        <?php echo e(ucfirst(str_replace("_", " ", $status))); ?>
                                    </span>
                                </div>
                            </div>

                            <div class="ps-5 pe-5 mt-4">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col">Product Name</th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Price</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($items as $d2) { ?>
                                            <tr>
                                                <td><?php echo e($d2["product_name"]); ?></td>
                                                <td><?php echo (int) $d2["oi_qty"]; ?></td>
                                                <td><?php echo e(number_format((float) $d2["unit_price"] * (int) $d2["oi_qty"], 2)); ?> LKR</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex flex-column align-items-end pe-5 mt-2">
                                <h5>Delivery Fee : <span class="text-muted"><?php echo e(number_format((float) DELIVERY_FEE, 2)); ?> LKR</span></h5>
                                <h3>Net Total : <span class="text-warning"><?php echo e(number_format((float) $d["amount"], 2)); ?> LKR</span></h3>
                                <?php if ($status === "paid" || $status === "paid_unfulfilled") { ?>
                                    <a class="btn btn-outline-info mt-3" href="invoice.php?orderId=<?php echo (int) $d["ohid"]; ?>">View Invoice</a>
                                <?php } ?>
                            </div>

                        </div>
                        <!-- order history card -->

                        <?php
                    }
                    ?>

                    <div class="col-12 text-center mt-1 mb-5">
                        <a href="index.php" class="btn btn-outline-light mt-2 col-4">Start Shopping Again</a>
                    </div>

                    <?php
                } else {
                    // empty
                    ?>
                    <div class="col-12 text-center mb-5">
                        <h2 class="a8">You have not placed any order!</h2>
                        <img src="assets/img/32.png" class="b8 d-flex justify-content-center">
                        <a href="index.php" class="btn btn-outline-light mt-4 col-4">Start Shopping</a>
                    </div>

                    <?php
                }
                ?>

            </div>
        </div>


        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/main.js"></script>
    </body>

    </html>


    <?php

} else {
    header("Location: homepage.php");
    exit();
}

?>