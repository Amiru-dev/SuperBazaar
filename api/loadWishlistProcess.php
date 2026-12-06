<?php

require_once __DIR__ . "/../includes/userAuth.php";
require_once __DIR__ . "/../includes/connection.php";

$user = $_SESSION["u"];
$userId = (int) $user["id"];
$netTotal = 0.0;
$itemCount = 0;

$rows = Database::fetchAll(
    "SELECT `wishlist`.`wishlist_id`, `wishlist`.`wishlist_qty`, `wishlist`.`stock_stock_id`,
            `stock`.`stock_id`, `stock`.`price`, `stock`.`qty` AS `available`,
            `product`.`name`, `product`.`path`, `color`.`color_name`, `series`.`series_name`
     FROM `wishlist`
     INNER JOIN `stock` ON `wishlist`.`stock_stock_id` = `stock`.`stock_id`
     INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
     INNER JOIN `color` ON `product`.`color_color_id` = `color`.`color_id`
     INNER JOIN `series` ON `product`.`series_series_id` = `series`.`series_id`
     WHERE `wishlist`.`user_id` = ?
     ORDER BY `wishlist`.`wishlist_id` ASC",
    [$userId]
);

if (count($rows) > 0) {
    ?>

    <div class="mb-4">
        <h1 class="a18">Wishlist</h1>
    </div>

    <?php
    foreach ($rows as $d) {
        $wishlistId = (int) $d["wishlist_id"];
        $stockId = (int) $d["stock_id"];
        $lineQty = (int) $d["wishlist_qty"];
        $total = ((float) $d["price"]) * $lineQty;
        $netTotal += $total;
        $itemCount += $lineQty;
        ?>

        <!-- wishlist itmes start -->
        <div class="col border border-3 rounded-5 p-3 mb-2 d-flex justify-content-between">
            <div class="d-flex align-items-center col-5">
                <img src="<?php echo e($d['path']); ?>" alt="" class="rounded-4" width="200px">
                <div class="ms-5">
                    <h4 class="text-info"> <?php echo e($d['name']); ?> </h4>
                    <p class="text-muted mt-0 mt-3">Color : <?php echo e($d['color_name']); ?> </p>
                    <p class="text-muted">Size : <?php echo e($d['series_name']); ?></p>
                    <h4 class="text-warning">Price : <?php echo e(number_format((float) $d['price'], 2)); ?> LKR</h4>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light btn-sm" onclick="decrementWishlistQty(<?php echo $wishlistId; ?>);">-</button>
                <input type="number" id="qty2<?php echo $wishlistId; ?>"
                    class="form-control form-control-sm text-center" style="max-width: 100px;"
                    value="<?php echo $lineQty; ?>" disabled>
                <button class="btn btn-light btn-sm" onclick="incrementWishlistQty(<?php echo $wishlistId; ?>);">+</button>
            </div>
            <div class="d-flex align-items-center">
                <h3>Total : <span class="text-warning"> <?php echo e(number_format($total, 2)); ?> LKR</span></h3>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-success" onclick="addWishlistToCart(<?php echo $stockId; ?>, <?php echo $wishlistId; ?>);">Add to Cart</button>
                <button class="btn btn-sm btn-danger" onclick="removeWishlist(<?php echo $wishlistId; ?>);">X</button>
            </div>
        </div>
        <!-- wishlist items end -->

        <div class="col-12 mt-4">
            <hr>
        </div>

        <?php
    }
    ?>

    <!-- add to cart start -->
    <div class="d-flex flex-column align-items-end mb-2">
        <h5 class="mt-1">Number of Items : <span class="text-info"> <?php echo $itemCount; ?></span> </h5>
        <h2 class="mt-1">Net Total : <span class="text-warning"><?php echo e(number_format($netTotal, 2)); ?> LKR</span> </h2>
        <button class="btn btn-outline-danger col-3 mt-0 mb-0" onclick="emptyWishlist();">Empty
            Wishlist</button>
    </div>
    <!-- add to cart end -->

    <?php
} else {
    ?>

    <div class="col-12 text-center mb-5">
        <h2 class="a8">Your wishlist is empty !</h2>
        <img src="assets/img/note.jpg" class="b8 d-flex justify-content-center">
        <a href="index.php" class="btn btn-outline-light mt-4 col-4">Start Shopping</a>
    </div>

    <?php
}
