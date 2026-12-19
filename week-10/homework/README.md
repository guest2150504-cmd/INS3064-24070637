# Week 10 — Homework 10: Contact manager with PDO

## Task

Build a searchable contact directory with create, read, update and delete operations.

## Files

| File | Purpose |
| --- | --- |
| [contact_manager/](contact_manager/) | Application and detailed setup |
| [contact_manager/setup.sql](contact_manager/setup.sql) | Contact table and sample rows |
| [contact_manager/editor.php](contact_manager/editor.php) | Shared create and update form |
| [contact_manager/delete.php](contact_manager/delete.php) | Confirmation and deletion |
| [contact_manager/config.php](contact_manager/config.php) | PDO connection and query helper |

## How to run

1. Place the repository in C:/xampp/htdocs/INS3064-24070637 and start Apache and MySQL in XAMPP.
2. Import contact_manager/setup.sql in phpMyAdmin if the contact database has not been initialized. Weeks 10 and 11 share the same database.
3. Open http://localhost/INS3064-24070637/week-10/homework/contact_manager/

## What I built

The directory supports sorting, email validation, editing and deletion with confirmation.

## What I learned

- A prepared statement keeps data separate from SQL.
- A GET request can preview a deletion.
- Redirecting after POST avoids accidental resubmission.

## Problems and how I solved them

When editing an existing contact, its own address should remain valid. The duplicate email check excludes the current ID.

## Demo video

Replacement video needed
