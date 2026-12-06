<?php

require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$catId = appPostInt("cat", 1);
$page = appPostInt("p");
$resultsPerPage = 6;

if ($catId < 1) {
    $catId = 1;
}

$totalRow = Database::fetchOne(
    "SELECT COUNT(*) AS `total`
     FROM `stock`
     INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
     WHERE `product`.`category_cat_id` = ?",
    [$catId]
);

$total = (int) ($totalRow["total"] ?? 0);
$numOfPages = max(1, (int) ceil($total / $resultsPerPage));
$pageno = $page > 0 ? min($page, $numOfPages) : 1;
$offset = ($pageno - 1) * $resultsPerPage;

$rs = Database::search(
    "SELECT `stock`.*, `product`.*, `category`.`cat_name`
     FROM `stock`
     INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
     INNER JOIN `category` ON `product`.`category_cat_id` = `category`.`cat_id`
     WHERE `category`.`cat_id` = ?
     ORDER BY `stock`.`stock_id` ASC
     LIMIT ? OFFSET ?",
    [$catId, $resultsPerPage, $offset]
);

if ($rs->num_rows === 0) {
    $noResultsTitle = "No Products found.";
    $noResultsText = "There are no products in this category yet.";
    include __DIR__ . "/../includes/noResults.php";
    exit();
}

while ($d = $rs->fetch_assoc()) {
    $product = $d;
    include __DIR__ . "/../includes/productCard.php";
}
?>

<!-- pagination -->
<div class="d-flex justify-content-center mt-5 mb-3">
    <nav aria-label="Page navigation example">
        <ul class="pagination">
            <li class="page-item">
                <a class="page-link" <?php if ($pageno <= 1) {
                    echo 'href="#"';
                } else { ?>
                        onclick="loadCategory(<?php echo $catId; ?>, <?php echo $pageno - 1; ?>);" <?php } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <?php for ($y = 1; $y <= $numOfPages; $y++) { ?>
                <li class="page-item <?php echo $y === $pageno ? "active" : ""; ?>">
                    <a class="page-link" onclick="loadCategory(<?php echo $catId; ?>, <?php echo $y; ?>);"><?php echo $y; ?></a>
                </li>
            <?php } ?>

            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $numOfPages) {
                    echo 'href="#"';
                } else { ?>
                        onclick="loadCategory(<?php echo $catId; ?>, <?php echo $pageno + 1; ?>);" <?php } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
<!-- pagination -->
