<?php

require_once __DIR__ . "/auth.php";

if (!appCurrentAdmin()) {
    header("Location: adminSignIn.php");
    exit();
}
