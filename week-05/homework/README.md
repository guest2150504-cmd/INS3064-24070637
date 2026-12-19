# Week 05 — Homework 05: University queries

## Task

Write ten queries against the Week 04 sample database.

## Files

| File | Purpose |
| --- | --- |
| [university_queries.sql](university_queries.sql) | Queries with descriptions and expected results |

## How to run

Start MySQL and Apache. Use the populated Week 04 database. In phpMyAdmin, select `university_db` and run each query separately in the SQL tab. Compare the results with the comments.

[Original repository for reference](https://github.com/guest2150504-cmd/NguyenThinh-24070637-univeristy_queries-2)

## What I built

The queries progress from student filters to a registration report that joins four tables.

## What I learned

- WHERE filters individual rows.
- HAVING filters groups after aggregation.
- A join retrieves related information without storing it twice.

## Problems and how I solved them

Equal grades can make the top three results unpredictable. Query 5 uses the enrollment ID as a secondary sort key.

## Demo video

[Homework 05 demo](https://youtu.be/_-N8hk8-KXA)
