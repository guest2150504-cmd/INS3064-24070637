# Form Studio security checklist

Homework 14 · Nguyễn Đức Thịnh · 24070637

Paths below are relative to [product_app](product_app/). The audit covers the PHP application and its local server configuration.

## 1. CSRF protection

- [x] [Csrf.php](product_app/app/core/Csrf.php) generates 32 random bytes for each session. Authentication changes rotate the session and token.
- [x] Every form includes [token.php](product_app/app/views/token.php). This includes login, registration, logout, profile, password change, product and category create/edit/delete, and product search.
- [x] Auth::start checks every application POST before routing. A missing, non-string or mismatched token stops processing with HTTP 403. Search redirects to a shareable GET URL without the token.

## 2. XSS prevention

- [x] The h helper in public/index.php escapes text and attributes using htmlspecialchars with ENT_QUOTES, ENT_SUBSTITUTE and UTF-8. Product line breaks are inserted after escaping.
- [x] Reviewed app/views/layout.php, actions.php, form.php, token.php, passwords.php, auth/{login,register}.php, user/{profile,change-password}.php, categories/{index,create,edit}.php and products/{index,create,edit,detail}.php. Titles, messages, labels, field values, URLs, names and image attributes use escaped data or fixed strings.
- [x] The delete confirmation uses public/catalog.js without inline handlers. Product names with angle brackets, quotes and ampersands render as literal text.

## 3. SQL injection prevention

- [x] [Database.php](product_app/app/core/Database.php) disables PDO emulated prepares. Model::run prepares fixed SQL, binds typed parameters, then executes it.
- [x] Reviewed CategoryModel reads, counts and writes, ProductModel detail, search, filter, pagination and writes, UserModel identity, profile, password and token queries, and all RateLimiter transactions. No user input selects SQL identifiers. Search escapes LIKE wildcards.

## 4. Security headers

- [x] X-Content-Type-Options is nosniff.
- [x] X-Frame-Options is DENY.
- [x] X-XSS-Protection is 1 with mode=block for the course requirement. Escaping and CSP provide the main defenses.
- [x] Referrer-Policy is strict-origin-when-cross-origin.
- [x] Content-Security-Policy restricts default, script, style and form sources to self. It disallows frames around this page, plugins and base overrides. All assets are local.

[Security.php](product_app/app/core/Security.php) runs before output. The local router includes static responses. Apache uses the top-level .htaccess with mod_headers. Local HTTP checks covered redirects, normal pages, errors and uploaded images.

## 5. Rate limiting

- [x] [RateLimiter.php](product_app/app/core/RateLimiter.php) stores failure timestamps per REMOTE_ADDR in login_attempts. A transaction locks the address row. Only failures in the previous 900 seconds count.
- [x] Failure five and subsequent attempts receive HTTP 429, a remaining time in minutes and Retry-After in seconds. A blocked retry does not extend the window.
- [x] A successful login clears prior failures. Expired entries are removed. Local checks covered the fifth failure, a blocked valid login, reset on success and simulated expiry.

## 6. File upload security

- [x] [Upload.php](product_app/app/core/Upload.php) checks upload status, is_uploaded_file and a maximum file size of 2 MiB.
- [x] Only jpg, jpeg, png and gif are accepted. Both finfo_file and getimagesize must agree with the extension.
- [x] A random 16-byte value supplies the filename. Apache disables directory listing and CGI and serves allowed filenames with the static handler. The local router serves only matching image paths. Tested a valid PNG, incorrect content, a wrong extension and an oversized file.

## 7. Authentication security

- [x] UserModel uses password_hash with PASSWORD_DEFAULT. Login and password changes use password_verify.
- [x] [Auth.php](product_app/app/core/Auth.php) regenerates the ID on login, restoration and password changes. Sessions expire after 30 idle minutes. Password changes invalidate old sessions.
- [x] Remembered access lasts up to 30 days. The database stores a SHA-256 digest and expiry. Restoration compares digests with hash_equals and atomically replaces the token. Logout revokes it and destroys the session.
- [x] Cookies use HttpOnly, SameSite=Lax, an application path and Secure on HTTPS or in production.

## 8. Additional measures

- [x] Login errors do not distinguish unknown accounts from incorrect passwords. Unexpected exceptions return a generic response and log only the class and source location.
- [x] Connection settings live in config/database.php with environment overrides. Local launcher data, sessions and uploaded images are excluded from Git.
- [x] public/index.php disables display_errors and enables logging. Set display_errors=Off in the production PHP configuration as well to cover startup errors.
