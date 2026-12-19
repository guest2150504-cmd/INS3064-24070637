# Week 12 — Homework 12: Product management system

## Task

Manage products, categories and images with validation and pagination.

## Files

| File | Purpose |
| --- | --- |
| [product_app/](product_app/) | Application and setup |
| [product_app/sql/schema.sql](product_app/sql/schema.sql) | Categories and sample products |
| [DEMO.md](DEMO.md) | Walkthrough |
| [start.cmd](start.cmd) | Optional Windows launcher |

## How to run

1. Place the repository in C:/xampp/htdocs/INS3064-24070637 and start Apache and MySQL in XAMPP.
2. Import product_app/sql/schema.sql once into a fresh environment and make sure product_app/public/uploads is writable.
3. Open http://localhost/INS3064-24070637/week-12/homework/product_app/

On Windows with XAMPP 8.0.30 in C:\xampp and Node.js 18 or later, double-click start.cmd. The local launcher uses a separate MariaDB data directory in .runtime and port 13312. It opens the application on localhost (port 8012 if port 80 is busy). Keep the console open and press Enter there when finished. The standard XAMPP installation in the application README does not require Node.js.

## What I built

The catalog supports image replacement, category filtering, keyword search and paginated results.

## What I learned

- Form validation applies to files as well as text.
- Paging links must preserve the active filters.
- A left join retains products without a category.

## Problems and how I solved them

Deleting a category should preserve its products. ON DELETE SET NULL lets the catalog display those items as Uncategorized.

## Demo video

[Homework 12 demo](https://youtu.be/k6BhoD6ImM0)
