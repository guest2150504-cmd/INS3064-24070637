# Form Studio | AJAX product catalog

Homework 15 builds on the authenticated PHP MVC catalog from Homework 14. The product screen uses jQuery 3.7.1 for listing, live search, category filtering, creation, image uploads, editing and deletion. The account, profile, password and category screens retain the PHP form workflow.

## Manual setup

1. Use XAMPP with PHP 8.0 or later, PDO MySQL, mbstring, fileinfo, Apache mod_rewrite and .htaccess overrides. Start Apache and MySQL.
2. Copy this entire folder, including hidden .htaccess files, to `C:\xampp\htdocs\INS3064\product_app` on a fresh installation. If another assignment already uses that path, copy it as `homework15` instead. Allow PHP to write to `public/uploads/`.
3. In [phpMyAdmin](http://localhost/phpmyadmin/), use **Import** at server level and choose [sql/schema.sql](sql/schema.sql) once. It creates `ins3064_hw15`, the products, categories, users and login_attempts tables, three categories and 23 products. Skip the import if you used the installer.
4. Check [config/database.php](config/database.php). The local defaults are 127.0.0.1, port 3306, user root and an empty password. For custom credentials, configure DB_PORT, DB_NAME, DB_USER and DB_PASSWORD in the server environment. Keep real credentials outside Git.
5. Open [the course path](http://localhost/INS3064/product_app/) or [the separate installation](http://localhost/INS3064/homework15/). The root redirects to public/. Create a new account with a valid email and a password of at least eight characters, then sign in.

If login or API routes return 404, verify mod_rewrite, AllowOverride All and both the root and public .htaccess files. A 500 response on first use can indicate an unavailable MySQL server or a missing schema. Check the Apache error log.

## How the table works

[layout.php](app/views/layout.php) loads jQuery from the CDN with an integrity check. [app.js](public/js/app.js) falls back to a local copy, loads categories and products, then fills the empty table in [index.php](app/views/products/index.php). Each row is cloned from [_product_row.php](app/views/products/_product_row.php). The table shows ten items per page. With JavaScript disabled, [fallback.php](app/views/products/fallback.php) keeps search, pagination and standard PHP forms available.

The input handler cancels stale requests and waits 300 ms after the last keystroke. Both filters travel in one GET. A pending request counter keeps the loading indicator active until all requests finish. Failed loads offer Retry. The modal shows server validation errors beside fields and accepts JPEG, PNG and GIF uploads up to 2 MiB. Successful deletion fades out the confirmed row and adjusts pagination.

## JSON API

Routes are relative to the installation folder or its public/ directory. Sign in first. The browser sends X-Requested-With on AJAX calls and X-CSRF-Token for writes. See [Router.php](app/core/Router.php) and [ApiController.php](app/controllers/ApiController.php).

| Method | Path | Result |
| --- | --- | --- |
| GET | `api/categories` | All categories |
| GET | `api/products?search=lamp&category_id=1` | Matching products with optional name and category filters |
| POST | `api/products` | Create from FormData and return the product with status 201 |
| POST | `api/products/{id}` | Update fields and optionally replace the image |
| DELETE | `api/products/{id}` | Remove the product and its stored image |

Every response contains success, data, message and errors. Creation also exposes the new record as product. Successful reads, edits and deletes use HTTP 200. Invalid input, expired sessions, rejected tokens, missing resources, unsupported methods and server errors use 400, 401, 403, 404, 405 and 500 respectively.

## Quick checks

- Search for `lamp`, switch between Furniture and Lighting, clear the search, then reset all filters.
- Save an empty form to see field errors. Create a product with a small image, edit its price and confirm that the image stays in place. Filter by the new name and delete the only matching row.
- In DevTools, select Offline and type another query. Restore the network and press Retry. Disable JavaScript and reload to check the PHP fallback.

The bundled jQuery copy retains its [MIT license](public/js/jquery-LICENSE.txt).
