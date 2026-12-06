<?php

require_once __DIR__ . "/auth.php";

if (!appCurrentUser()) {
    header("Location: signIn.php");
    exit();
}
