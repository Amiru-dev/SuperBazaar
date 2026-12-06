<?php

require_once __DIR__ . "/../includes/connection.php";

appRequirePost();

$page = appPostInt("pg");
$color = appPostInt("co");
$cat = appPostInt("cat");
$brand = appPostInt("b");
$series = appPostInt("s");
$minPrice = isset($_POST["min"]) && is_numeric($_POST["min"]) ? (float) $_POST["min"] : 0.0;
$maxPrice = isset($_POST["max"]) && is_numeric($_POST["max"]) ? (float) $_POST["max"] : 0.0;
$resultsPerPage = 6;

$base = " FROM `stock`
    INNER JOIN `product` ON `stock`.`product_id` = `product`.`id`
    INNER JOIN `brand` ON `product`.`brand_brand_id` = `brand`.`brand_id`
    INNER JOIN `color` ON `product`.`color_color_id` = `color`.`color_id`
    INNER JOIN `category` ON `product`.`category_cat_id` = `category`.`cat_id`
    INNER JOIN `series` ON `product`.`series_series_id` = `series`.`series_id`";

$conditions = [];
$params = [];

if ($color > 0) {
    $conditions[] = "`color`.`color_id` = ?";
    $params[] = $color;
}

if ($cat > 0) {
    $conditions[] = "`category`.`cat_id` = ?";
    $params[] = $cat;
}

if ($brand > 0) {
    $conditions[] = "`brand`.`brand_id` = ?";
    $params[] = $brand;
}

if ($series > 0) {
    $conditions[] = "`series`.`series_id` = ?";
    $params[] = $series;
}

if ($minPrice > 0) {
    $conditions[] = "`stock`.`price` >= ?";
    $params[] = $minPrice;
}

if ($maxPrice > 0) {
    $conditions[] = "`stock`.`price` <= ?";
    $params[] = $maxPrice;
}

$where = count($conditions) > 0 ? " WHERE " . implode(" AND ", $conditions) : "";

$totalRow = Database::fetchOne("SELECT COUNT(*) AS `total`" . $base . $where, $params);
$total = (int) ($totalRow["total"] ?? 0);
$numOfPages = max(1, (int) ceil($total / $resultsPerPage));
$pageno = $page > 0 ? min($page, $numOfPages) : 1;
$offset = ($pageno - 1) * $resultsPerPage;

$rs = Database::search(
    "SELECT `stock`.*, `product`.*" . $base . $where . " ORDER BY `stock`.`price` ASC LIMIT ? OFFSET ?",
    array_merge($params, [$resultsPerPage, $offset])
);

if ($rs->num_rows === 0) {
    $noResultsTitle = "No results found.";
    $noResultsText = "We couldn't find any matches. Try changing your filters.";
    $noResultsBrowse = true;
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
                        onclick="advSearchProduct(<?php echo $pageno - 1; ?>);" <?php } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <?php for ($y = 1; $y <= $numOfPages; $y++) { ?>
                <li class="page-item <?php echo $y === $pageno ? "active" : ""; ?>">
                    <a class="page-link" onclick="advSearchProduct(<?php echo $y; ?>);"><?php echo $y; ?></a>
                </li>
            <?php } ?>
            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $numOfPages) {
                    echo 'href="#"';
                } else { ?>
                        onclick="advSearchProduct(<?php echo $pageno + 1; ?>);" <?php } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
<!-- pagination -->
