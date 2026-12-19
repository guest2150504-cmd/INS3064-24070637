# Week 11 — Homework 11: Contact manager in MVC

## Task

Separate contact storage, request handling and page rendering using MVC.

## Files

| File | Purpose |
| --- | --- |
| [contact_manager/](contact_manager/) | Application, route table and setup |
| [contact_manager/setup.sql](contact_manager/setup.sql) | MySQL setup |
| [contact_manager/public/index.php](contact_manager/public/index.php) | Front controller |
| [contact_manager/app/](contact_manager/app/) | Models, views and controllers |

## How to run

1. Place the repository in C:/xampp/htdocs/INS3064-24070637 and start Apache and MySQL in XAMPP.
2. Import contact_manager/setup.sql in phpMyAdmin if the contact database has not been initialized. Weeks 10 and 11 share the same database.
3. Open http://localhost/INS3064-24070637/week-11/homework/contact_manager/

## What I built

The front controller sends each contact request to a controller, which calls the model and renders a view.

## What I learned

- An autoloader locates classes by namespace.
- A router chooses the action for a request.
- A model can reuse one PDO connection per request.

## Problems and how I solved them

Several actions need the same database connection. Database::getInstance() provides it through the shared model.

## Demo video

[Homework 11 demo](https://youtu.be/3rI7soZB_GQ)
