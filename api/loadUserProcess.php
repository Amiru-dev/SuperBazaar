<?php

require_once __DIR__ . "/../includes/adminAuth.php";
require_once __DIR__ . "/../includes/connection.php";

$rows = Database::fetchAll(
    "SELECT * FROM `user` WHERE `user_type_id` = 2 ORDER BY `id` ASC"
);

foreach ($rows as $d) {
    ?>
    <tr>
        <th scope="row"><?php echo (int) $d["id"]; ?></th>
        <td><?php echo e($d["fname"]); ?></td>
        <td><?php echo e($d["lname"]); ?></td>
        <td><?php echo e($d["email"]); ?></td>
        <td><?php echo e($d["mobile"]); ?></td>
        <td><?php echo (int) $d["status"] === 1 ? "Active" : "Inactive"; ?></td>
    </tr>
    <?php
}
