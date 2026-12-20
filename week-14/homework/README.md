# Homework 14 — Security Methods

Nguyễn Đức Thịnh · 24070637 · INS3064

[Assignment](https://hieutachi.github.io/INS3064-Student-Site/homework/session-14/homework.html) · [Source](product_app/) · [Database schema](product_app/sql/schema.sql) · [Security checklist](SECURITY_CHECKLIST.md)

## Run with XAMPP

Start **Apache** and **MySQL** in the XAMPP Control Panel. Once installed, open [Form Studio](http://localhost/INS3064/homework14/). The application uses Apache on port 80 and MariaDB on port 3306. [phpMyAdmin](http://localhost/phpmyadmin/index.php?route=/database/structure&db=ins3064_hw14) shows the four tables in `ins3064_hw14`.

### First installation

Choose one method. Keep the Homework 12 directory intact.

- **Windows installer.** With XAMPP at `C:\xampp`, Node.js 20+ and the default local database account, run [Install-XAMPP.cmd](Install-XAMPP.cmd) once. It copies only the application into `C:\xampp\htdocs\INS3064\homework14` and checks the login page. If the old isolated catalog is available locally, it migrates the tables into an empty database. Otherwise, it loads the sample schema. It leaves an existing populated catalog intact and stops if the schema is incomplete.
- **Manual installation.** Follow the [Apache setup instructions](product_app/README.md). Use this option if Node.js is unavailable or XAMPP is installed elsewhere.

Register a demo account on a fresh installation. No accounts, uploads or session data are included in the repository. The legacy `start.cmd` runs an independent database and is unnecessary for standard XAMPP.

## One-minute demo

| Time | Action |
| --- | --- |
| 0–10 s | Start signed in on Products. Search for **lamp** to show a valid request. |
| 10–20 s | Show the [earlier redirect](../../week-12/homework/product_app/public/index.php#L29-L31) and the current [POST check](product_app/app/core/Auth.php#L18). |
| 20–30 s | In [Csrf.php](product_app/app/core/Csrf.php#L9-L16), show the token comparison and HTTP 403 response. |
| 30–45 s | Inspect the search input in the local browser. Remove only the hidden csrf_token field from the search form and click Search again. |
| 45–52 s | Hold the 403 response on screen. No product data has changed. |
| 52–60 s | Scroll through [Security.php](product_app/app/core/Security.php) and the [security checklist](SECURITY_CHECKLIST.md). |

Homework 14 demo — video link pending.
