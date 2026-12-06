<?php

/**
 * Renders one product card. Expects $product from a stock/product join.
 */
$cardStockId = (int) ($product["stock_id"] ?? 0);
$cardName = (string) ($product["name"] ?? "");
$cardPath = (string) ($product["path"] ?? "");
$cardPrice = (float) ($product["price"] ?? 0);
$cardCategory = productCategoryLabel((int) ($product["category_cat_id"] ?? 0));

?>
<div class="card" style="width: 360px">
    <div class="a13">
        <a href="singleProductView.php?s=<?php echo $cardStockId; ?>">
            <img src="<?php echo e($cardPath); ?>" class="card-img-top mt-3" alt="<?php echo e($cardName); ?>">
        </a>
        <div class="card-body">
            <h5 class="card-title text-center"><?php echo e($cardName); ?></h5>
            <p class="card-text text-center mt-4"><?php echo $cardCategory !== "" ? "- " . e($cardCategory) . " -" : ""; ?></p>
            <h3 class="card-text text-center mt-4 mb-2"><?php echo e(number_format($cardPrice, 2)); ?> LKR</h3>
        </div>
    </div>

    <div class="justify-content-center mt-2">
        <button class="btn btn-outline-info col-12 mb-2" onclick="addtoWishlist(<?php echo $cardStockId; ?>);">Add to
            Wishlist</button>

        <a href="singleProductView.php?s=<?php echo $cardStockId; ?>">
            <button class="btn btn-outline-light col-12 mb-2">Add to Cart</button>
        </a>

        <a href="singleProductView.php?s=<?php echo $cardStockId; ?>">
            <button class="btn btn-outline-warning col-12 mb-2">Buy Now</button>
        </a>
    </div>
</div>
