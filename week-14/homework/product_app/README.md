# Form Studio — Homework 14

Security audit of the product catalog. The app extends the shared Homework 12 catalog with accounts, session checks and account settings. It includes 23 products in three categories. Registered users manage the same catalog.

## Standard XAMPP setup

1. Use PHP 8.0+ with pdo_mysql, fileinfo and mbstring. Enable Apache mod_rewrite, mod_headers and .htaccess overrides. Start MySQL and Apache.
2. Copy only this `product_app` directory to `C:\xampp\htdocs\INS3064\product_app`. Keep existing assignments separate. To avoid replacing an existing installation, use the [isolated launcher](../README.md).
3. Import [sql/schema.sql](sql/schema.sql) once in phpMyAdmin. Use a fresh database. The script creates `ins3064_hw14` and seeds the catalog. It contains no preset user credentials.
4. Check [config/database.php](config/database.php). Local defaults use 127.0.0.1, port 3306 and the default XAMPP root account. Override DB_NAME, DB_PORT, DB_USER and DB_PASSWORD in the environment if needed. Use a dedicated database account and HTTPS with APP_ENV=production outside local development.
5. Make `public/uploads` writable and keep its .htaccess file. Open [the application](http://localhost/INS3064/product_app/).

## Verify the flow

- Register with a unique username and email. Confirm a password of at least eight characters and at most 72 bytes. Check the one-time success banner, then log in with either identifier.
- Select **Remember me**, remove only the FORMSTUDIO14 session cookie in browser storage and reload Products. The app should restore the session and rotate the persistent token. Its original 30-day deadline stays fixed.
- Open Profile to update the email. Change the password using the current one. This revokes remembered logins and invalidates other sessions. Log out and open `public/?s=categories` to check the redirect.
- Add a category and create a product with a JPEG, PNG or GIF up to 2 MiB. Edit the product, check its details, filter by Lighting, search for lamp and open page 2. Deleting a category leaves its products uncategorized.
- [Auth.php](app/core/Auth.php) manages sessions. [Router.php](app/core/Router.php) checks access before selecting a controller. [UserModel.php](app/models/UserModel.php) stores password hashes and token digests.

## Security review

[Security checklist](../SECURITY_CHECKLIST.md) covers the session token, output escaping, native PDO statements, five response headers, upload validation and the sliding 15-minute login limit. Five failures from the same IP return HTTP 429 with a retry time. Check headers in DevTools under Network → document → Response Headers. The browser demonstration in [DEMO.md](../DEMO.md) uses a harmless search form to show a rejected request.
