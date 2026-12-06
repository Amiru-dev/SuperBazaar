<?php

require_once __DIR__ . "/../includes/auth.php";

appRequirePost();

if (isset($_SESSION["a"])) {
    appLogoutAdmin();
    echo "Success";
} else {
    echo "Please Sign In first";
}
