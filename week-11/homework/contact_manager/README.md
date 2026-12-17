# Contact Manager — Homework 11

Nguyễn Đức Thịnh · 24070637 · INS3064

## Run with XAMPP

1. Start Apache and MySQL. Enable pdo_mysql and mbstring in PHP 8.0 or newer.
2. Copy the contact_manager directory to C:\xampp\htdocs\INS3064\contact_manager.
3. Open http://localhost/phpmyadmin, select Import and choose setup.sql. It creates contact_manager.contacts and adds five sample contacts. Existing contacts with the same email are preserved. If your Homework 10 database already uses the specified schema, you can use it directly.
4. The default connection is 127.0.0.1:3306, user root and an empty password. Adjust config/database.php or set its CONTACT_DB_* environment variables if your installation differs.
5. Open http://localhost/INS3064/contact_manager/. The directory redirects to the public front controller.

## Request flow

The public front controller starts a session and loads bootstrap.php. The autoloader maps the App namespace to the core, models and controllers directories. Router selects an action using the route query parameter and HTTP method. For example, opening public/?route=/contacts/edit&id=1 invokes ContactController::edit(). The controller asks ContactModel for that row and renders the edit form within the shared layout.

Model obtains the PDO connection from Database::getInstance(). ContactModel inherits that connection and owns every contact query. The controller validates user input and passes it to the model. Views escape user data, show validation messages and retain submitted values. Successful writes redirect to the list and set a one-time session message.

| Action | Method | Route parameter |
| --- | --- | --- |
| Search and sort contacts | GET | / |
| Add form | GET | /create |
| Save new contact | POST | /store |
| Edit form | GET | /edit or /contacts/edit, with id |
| Save changes | POST | /update, with id |
| Preview deletion | GET | /delete, with id |
| Confirm deletion | POST | /delete, with id |

## Check the application

Search by name and email. Click a column heading twice to reverse the sort. Add a contact, try a duplicate email, then correct it and save. Open Edit to change its group or notes. Click Delete, cancel once, then confirm. Check that refreshing the list does not repeat the operation.

## OBS demo (about 90 seconds)

| Time | Show | Suggested narration |
| --- | --- | --- |
| 0–15 s | In VS Code, expand app/core, controllers, models and views, then public. | I am Nguyễn Đức Thịnh, student ID 24070637. For Homework 11 I organized my contact manager using MVC. |
| 15–30 s | Open ContactModel.php and Model.php. | My contact model reads and writes contacts with prepared statements. It inherits its PDO connection from the base model. |
| 30–45 s | Open ContactController.php at edit(). | My controller reads the contact ID, asks the model for that contact and loads the edit view. |
| 45–62 s | Open Router.php. Point to the edit route and controller call. | The router reads the requested route and HTTP method. A GET request for contacts/edit dispatches to the edit action. |
| 62–80 s | Open the localhost list. Click Edit on a sample row, change its notes and save. | Here is the same flow in the browser. The form loads the contact, and the list shows a confirmation after I save. |
| 80–95 s | Scroll through public/index.php, bootstrap.php and Database.php. | The front controller starts the request. The autoloader locates each class, and the database singleton reuses one PDO connection per request. |

[Homework 11 demo](https://youtu.be/3rI7soZB_GQ).
