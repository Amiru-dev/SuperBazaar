<?php

$noResultsTitle = $noResultsTitle ?? "No results found.";
$noResultsText = $noResultsText ?? "We couldn't find any matches.";
$noResultsBrowse = $noResultsBrowse ?? false;

?>
<style>
    .no-results {
        text-align: center;
        margin-top: 100px;
    }

    .no-results img {
        width: 200px;
        margin-bottom: 20px;
    }

    .no-results h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        padding: 5px 0;
        color: white;
        background-color: #212529;
    }

    .no-results h1:hover,
    .no-results h2:hover {
        color: black;
        background-color: orange;
    }

    .no-results h2 {
        font-size: 1.5rem;
        margin-bottom: 30px;
        color: white;
        background-color: black;
        padding: 5px 0;
    }

    .no-results .btn {
        font-size: 1.2rem;
        padding: 10px 20px;
    }

    .error {
        background-color: white;
        padding: 10px;
    }
</style>

<div class="no-results">
    <img src="assets/img/error.png" height="200px" width="200px" class="error custom-div mt-4" alt="No results found">
    <h1 class="custom-div"><?php echo e($noResultsTitle); ?></h1>
    <h2 class="mt-4 custom-div"><?php echo e($noResultsText); ?></h2>
    <?php if ($noResultsBrowse) { ?>
        <a href="index.php" class="btn btn-light">Browse Categories</a>
    <?php } ?>
</div>
