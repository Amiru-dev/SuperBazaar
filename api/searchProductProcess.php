<?php

require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$product = appPost("p");
$page = appPostInt("pg");
$resultsPerPage = 6;

if ($product === "" || strlen($product) > 100) {
    $noResultsTitle = "No results found.";
    $noResultsText = "Please enter a product name to search.";
    $noResultsBrowse = true;
    include __DIR__ . "/../includes/noResults.php";
    exit();
}

$like = "%" . $product . "%";

$totalRow = Database::fetchOne(
    "SELECT COUNT(*) AS `total`
     FROM `stock`
     INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
     WHERE `product`.`name` LIKE ?",
    [$like]
);

$total = (int) ($totalRow["total"] ?? 0);
$numOfPages = max(1, (int) ceil($total / $resultsPerPage));
$pageno = $page > 0 ? min($page, $numOfPages) : 1;
$offset = ($pageno - 1) * $resultsPerPage;

$rs = Database::search(
    "SELECT `stock`.*, `product`.*
     FROM `stock`
     INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
     WHERE `product`.`name` LIKE ?
     ORDER BY `product`.`name` ASC
     LIMIT ? OFFSET ?",
    [$like, $resultsPerPage, $offset]
);

if ($rs->num_rows === 0) {
    $noResultsTitle = "No results found.";
    $noResultsText = "We couldn't find any matches. Would you like to browse our categories instead?";
    $noResultsBrowse = true;
    include __DIR__ . "/../includes/noResults.php";
    exit();
}

while ($d = $rs->fetch_assoc()) {
    $productRow = $d;
    $product = $productRow;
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
                        onclick="searchProduct(<?php echo $pageno - 1; ?>);" <?php } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>

            <?php for ($y = 1; $y <= $numOfPages; $y++) { ?>
                <li class="page-item <?php echo $y === $pageno ? "active" : ""; ?>">
                    <a class="page-link" onclick="searchProduct(<?php echo $y; ?>);"><?php echo $y; ?></a>
                </li>
            <?php } ?>

            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $numOfPages) {
                    echo 'href="#"';
                } else { ?>
                        onclick="searchProduct(<?php echo $pageno + 1; ?>);" <?php } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
<!-- pagination -->
