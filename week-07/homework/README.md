# Week 07 — Homework 07: Advanced bookstore queries

## Task

Build ten bookstore reports using joins, aggregates, subqueries and a view.

## Files

| File | Purpose |
| --- | --- |
| [bookstore_queries.sql](bookstore_queries.sql) | Reports and expected output |

## How to run

Load the Week 06 sample data first. Use MySQL 8 or a compatible server. Select `bookstore_db` in phpMyAdmin and run the statements in order, including the view definition before its verification query.

[Original repository for reference](https://github.com/guest2150504-cmd/NguyenThinh-24070637-Homework-7-)

## What I built

The reports cover book sales, customer spending, reviews and monthly totals.

## What I learned

- A join can produce several rows per order.
- COUNT(DISTINCT ...) counts each order once.
- A view gives a reusable name to a report.

## Problems and how I solved them

An order may contain several books. Counting distinct order identifiers keeps the order count accurate in the spending report.

## Demo video

[Homework 07 demo](https://youtu.be/1u7Hg6U-62I)
