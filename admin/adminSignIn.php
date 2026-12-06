<?php

require_once __DIR__ . "/../includes/auth.php";

if (appCurrentAdmin()) {
    header("Location: adminDashboard.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In | SuperBazaar</title>
    <link rel="icon" href="../assets/img/logo.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="b6">

    <!-- Admin Sign In Box -->
    <main class="adminSignInMain">
        <div class="container">
            <div class="adminSignInBox" id="signInBox">
                <h1 class="text-center">Admin Login</h1>

                <div class="mt-4">
                    <label for="un" class="l1">Username</label>
                    <input type="text" class="form-control border-dark" required placeholder="Enter admin username"
                        autocomplete="username" id="un" />
                </div>

                <div class="mt-3 mb-3">
                    <label for="pw" class="l1">Password</label>
                    <input type="password" class="form-control border-dark" required placeholder="Enter admin password"
                        autocomplete="current-password" id="pw" />
                </div>

                <div class="d-none" id="msgDiv" onclick="reload();">
                    <div class="alert alert-warning" id="msg"></div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-dark col-12" onclick="adminSignIn();">Sign In</button>
                </div>
            </div>
        </div>
    </main>
    <!-- Admin Sign In Box --->

    <!-- Footer -->
    <footer class="bg-dark text-light text-center py-2">
        &copy; 2024 SuperBazaar || All rights reserved.
    </footer>
    <!-- Footer -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>

</body>

</html>