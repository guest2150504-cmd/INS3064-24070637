# Homework 15 security checklist

Nguyen Duc Thinh | 24070637

- [Session handling](product_app/app/core/Auth.php) uses a separate session name and a path scoped to this installation. Sessions expire after 30 idle minutes. Login regenerates the session ID.
- [CSRF validation](product_app/app/core/Csrf.php) checks a session token on writes. Standard forms use a hidden field. AJAX supplies X-CSRF-Token. Rejected API requests return JSON with status 403.
- [Routing](product_app/app/core/Router.php) checks authentication before API dispatch. Unauthorized reads return JSON with status 401.
- [Database access](product_app/app/core/Database.php) uses native PDO prepares. [Product queries](product_app/app/models/ProductModel.php) bind search and category values and escape LIKE wildcards.
- [PHP rendering](product_app/public/index.php) escapes text and attributes. [jQuery rendering](product_app/public/js/app.js) inserts product and category names as text into a fixed template.
- [Headers](product_app/app/core/Security.php) restrict scripts to the same origin and code.jquery.com. The CDN script has an integrity attribute. Framing, plugins and base overrides are disabled.
- [Login throttling](product_app/app/core/RateLimiter.php) tracks five failures in a 15-minute window per client address.
- [Image handling](product_app/app/core/Upload.php) checks upload status, size, extension, MIME type and image metadata. Stored names are random. [Upload rules](product_app/public/uploads/.htaccess) limit access to expected image files.
- [API errors](product_app/public/index.php) return a generic JSON message on unexpected exceptions. PHP diagnostics go to server logs. Keep local database credentials and uploaded files out of the repository.
