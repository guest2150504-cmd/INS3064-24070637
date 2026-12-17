# Form Studio — Product Management System

INS3064 · Homework 12 · Nguyễn Đức Thịnh · 24070637

## Standard XAMPP setup

1. Use PHP 8.0+ with pdo_mysql, fileinfo and mbstring enabled. Start Apache and MySQL in XAMPP.
2. Copy product_app into C:\xampp\htdocs\INS3064. Make sure public/uploads is writable.
3. In phpMyAdmin, import sql/schema.sql once into a fresh environment. It creates ins3064_hw12 with three categories and 23 sample products. Do not import it again into a populated database.
4. Check config/database.php. The local defaults are 127.0.0.1, port 3306, root and an empty password. Set DB_USER, DB_PASSWORD, DB_PORT or DB_NAME in the server environment if needed. Do not commit credentials.
5. Open http://localhost/INS3064/product_app/ and select Products. Use only on a local development machine. This assignment has no authentication.

## Verification

- Create and edit a category. Create a product in it with a genuine JPEG, PNG or GIF up to 2 MB. Open the product name for details. Edit once without a new image and once with a replacement.
- Try a blank name, negative price, oversized image and renamed non-image. Invalid submissions should not create rows.
- Search for lamp under Lighting. Move to page 2 and back. The query and category should persist. Try an unmatched name, then Reset.
- Delete the category. The product remains as Uncategorized because of ON DELETE SET NULL. Delete the product and refresh. No form should be resubmitted.
- Check a narrow viewport and verify the action buttons wrap beneath each product.

The entry point is public/index.php. The controllers share request handling and flash messages in app/core/Controller.php. ProductModel uses a prepared COUNT and a paginated LEFT JOIN. Upload checks the file content and extension, generates a random name and removes obsolete images after successful changes.

[Homework 12 demo](https://youtu.be/k6BhoD6ImM0).
