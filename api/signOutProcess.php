<?php

require_once __DIR__ . "/../includes/auth.php";

appRequirePost();

if (isset($_SESSION["u"])) {
    appLogoutUser();
    echo "Success";
} else {
    echo "Please Sign In first";
}
