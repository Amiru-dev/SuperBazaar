<?php

// Copy this file to config.php and fill in your own credentials.
// config.php is gitignored so your secrets are never committed.

// Application environment: "local" or "production".
// LOCAL keeps sandbox checkout convenient (client-provided values are accepted).
// PRODUCTION requires server-side order creation and PayHere notification verification.
// The example defaults to production so a copied config can never accidentally
// trust client-supplied payment values. Set this to "local" only for development.
// If this is omitted, the app fails closed to production. Do NOT trust the Host
// header to decide this: an attacker can send "Host: localhost".
define("APP_ENV", "production");

// Public base URL without a trailing slash. Used for PayHere return/cancel/notify
// callbacks and password-reset links. Example production value:
// define("APP_URL", "https://shop.example.com");
define("APP_URL", "http://localhost/SuperBazaar");

// Random 64+ character secret used to sign remember-me cookies.
// Generate one with: php -r "echo bin2hex(random_bytes(32));"
define("APP_KEY", "CHANGE_ME_TO_A_RANDOM_64_CHARACTER_SECRET");

// Flat delivery fee, applied once per order.
define("DELIVERY_FEE", 1000.00);

// Database Configuration
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "YOUR_MYSQL_PASSWORD");
define("DB_NAME", "superbazaar");
define("DB_PORT", "3306");

// SMTP (Gmail) Configuration
define("SMTP_HOST", "smtp.gmail.com");
define("SMTP_USER", "your-email@gmail.com");
define("SMTP_PASS", "YOUR_GMAIL_APP_PASSWORD");
define("SMTP_PORT", 465);

// PayHere Configuration
define("PAYHERE_MERCHANT_ID", "YOUR_PAYHERE_MERCHANT_ID");
define("PAYHERE_MERCHANT_SECRET", "YOUR_PAYHERE_MERCHANT_SECRET");
// Keep false in production. Set true only for local sandbox testing.
define("PAYHERE_SANDBOX", false);

?>
