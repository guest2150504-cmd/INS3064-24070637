# Week 06 — Homework 06: Bookstore database and ERD

## Task

Design a normalized database for books, customers, orders and reviews.

## Files

| File | Purpose |
| --- | --- |
| [bookstore_erd.md](bookstore_erd.md) | Entity relationships and keys |
| [bookstore_db.sql](bookstore_db.sql) | Tables, sample records and calculated views |

## How to run

Start Apache and MySQL. Import the SQL file once into an empty `bookstore_db` in phpMyAdmin. Compare the ten tables and two views with the ERD.

[Screenshot](<Screenshot 2026-10-19 190958.png>)

[Original repository for reference](https://github.com/guest2150504-cmd/NguyenThinh-24070637-Homework-6)

## What I built

The design separates catalog information from orders and records the price at the time of sale.

## What I learned

- A junction table supports multiple authors per book.
- Order lines store quantities for specific books.
- Views can calculate totals from individual rows.

## Problems and how I solved them

Changing the current catalog price should not change past orders. Order lines keep the original sale price.

## Demo video

[Homework 06 demo](https://youtu.be/5o7L1IxZKIc)
