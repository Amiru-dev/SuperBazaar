# SuperBazaar — PC Components E-Commerce Platform

A responsive full-stack PHP & MySQL e-commerce web application for browsing and purchasing PC components, peripherals, and gaming gear, complete with an admin management dashboard, analytics charts, PayHere payment integration, and password reset via email.

---

## Screenshots

| Storefront home | Category catalog |
| :---: | :---: |
| ![SuperBazaar storefront homepage](docs/screenshots/storefront-home.webp) | ![SuperBazaar category catalog](docs/screenshots/storefront-category.webp) |
| **Product details** | **Admin dashboard** |
| ![SuperBazaar product detail page](docs/screenshots/storefront-product.webp) | ![SuperBazaar admin dashboard](docs/screenshots/admin-dashboard.webp) |
| **Mobile storefront** | **Mobile product details** |
| <img src="docs/screenshots/mobile-storefront.webp" width="250" alt="SuperBazaar mobile storefront"> | <img src="docs/screenshots/mobile-product.webp" width="250" alt="SuperBazaar mobile product page"> |

*Screenshots use the bundled demo catalog and accounts.*

---

## Features

### Customer Storefront
- **Responsive on Every Screen:** Dedicated desktop and mobile layouts, including a collapsible navbar, swipeable category strip, adaptive product grid, and stacked product details on phones.
- **Product Catalog & Filtering:** Browse 19 hardware categories (`category.php?id=...`), live search, and multi-criteria filtering (color, category, brand, series, min/max price).
- **Cart & Wishlist:** Add, update quantities, remove items, and manage your wishlist.
- **Checkout & Payments:** Integrated with **PayHere** (`api/paymentProcess.php`), with a direct local test path and server-verified production notifications, plus order history and printable invoices (`invoice.php`).
- **User Account:** Sign up, sign in with "Remember me", profile editing with validated image upload, order history (`orderHistory.php`), and email password reset via **PHPMailer** (`forgetPassword.php` / `resetPassword.php`).
- **Custom 404 Page:** Animated 404 error page (`404.php`) routed via `.htaccess`.

### Admin Dashboard (`/admin/`)
- **Mobile-Ready Admin:** Compact sign-in and sticky navigation sized for phones and tablets.
- **User Management:** Search users and toggle active/inactive status.
- **Product & Stock Management:** Register brands, categories, colors, series, products (with image upload validation), and update stock quantities/prices.
- **Reports & Analytics:** Printable User, Product, and Stock reports, plus interactive **Chart.js** visualizations (`chartMenu.php` / `chartView.php`) across Pie, Bar, Doughnut, and Line charts.

---

## Tech Stack

- **Backend:** PHP 8.2 (`mysqli`), PHPMailer
- **Database:** MySQL 8.0
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, SweetAlert2, Chart.js
- **Payments:** PayHere JS SDK (local sandbox) with verified server-to-server notifications in production

---

## Project Structure

```text
SuperBazaar/
├── admin/                  # Admin dashboard, reports, and Chart.js views
├── api/                    # Backend endpoints (*Process.php)
├── assets/
│   ├── css/                # Stylesheets (style.css, bootstrap.css)
│   ├── fonts/              # Custom fonts (HACKED.ttf)
│   ├── img/                # Logos, icons, productImg/, profileImg/
│   └── js/                 # main.js (storefront), admin.js (admin panel), bootstrap
├── database/
│   ├── README.md
│   └── superbazaar_full_setup.sql
├── docs/screenshots/       # Screenshots used in this README
├── includes/               # connection.php, auth guards, uploadHelper.php, navbars
├── vendor/phpmailer/       # PHPMailer library
├── config.example.php      # Configuration template (copy to config.php)
├── .htaccess               # Custom 404 routing
├── .gitignore              # Excludes config.php, .env, logs, OS files
└── *.php                   # Customer-facing pages (index.php, category.php, cart.php, ...)
```

---

## Local Setup

### 1. Prerequisites
- **XAMPP / WAMP / Laragon** (Apache with `mod_rewrite` enabled + PHP 8+ + MySQL 8.0)

### 2. Clone the Repository
```bash
git clone https://github.com/Amiru-dev/SuperBazaar.git
cd SuperBazaar
```
Place (or symlink) the project inside your web server root (e.g., `htdocs/SuperBazaar`).

### 3. Import the Database
```bash
mysql -u root -p < database/superbazaar_full_setup.sql
```
Or open `database/superbazaar_full_setup.sql` in **MySQL Workbench** or **phpMyAdmin** and execute it.

### 4. Configure Environment Credentials
Copy `config.example.php` to `config.php` and fill in your credentials (`config.php` is gitignored):

```bash
cp config.example.php config.php
```

Update `config.php` with your:
- **MySQL** host, user, password, database (`superbazaar`), and port (`3306`)
- **Gmail SMTP** email & App Password (for Forgot Password emails)
- **PayHere** Merchant ID, Merchant Secret, and sandbox flag
- **`APP_URL`** — public base URL (used for PayHere callbacks and reset links)
- **`APP_KEY`** — random secret for signing remember-me cookies
  (`php -r "echo bin2hex(random_bytes(32));"`)
- **`APP_ENV`** — set to `"local"` for development, `"production"` for any public server

In local mode checkout uses a server-issued session snapshot and finalizes directly, so the hosted
gateway is not required for testing. In production only the server-created pending order and a
verified PayHere `md5sig` notification can mark an order paid.

### 5. Run Locally
- **Storefront:** `http://localhost/SuperBazaar/index.php`
- **Admin Panel:** `http://localhost/SuperBazaar/admin/adminSignIn.php`

---

## Demo Data

The bundled SQL file seeds sample categories, brands, products, and demo customer/admin
accounts for local development only. Demo passwords are intentionally **not** published in this
README. Before deploying to a public server, replace every seeded account password (or delete
the demo accounts) and set `APP_ENV` to `production` in `config.php`.

*(See [database/README.md](database/README.md) for full schema details.)*

---

## License

This project is open-source for educational and portfolio use.
