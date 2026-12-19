# Week 04 — Homework 04: University database

## Task

Design a relational schema for university course registration.

## Files

| File | Purpose |
| --- | --- |
| [university_db.sql](university_db.sql) | Schema, keys, checks and sample data |

## How to run

Start MySQL and Apache. In phpMyAdmin, import the script into a disposable setup. It drops and recreates `university_db`, so export any existing data first. Check the six tables and ten enrollments.

## What I built

Five main tables and an enrollment table connect students to courses by semester.

## What I learned

- Foreign keys require matching parent rows.
- DECIMAL stores grades to a fixed precision.
- CHECK constraints limit GPA and grade values.

## Problems and how I solved them

A student can repeat a course in a later semester. A unique key on student, course and semester rejects duplicates only within the same term.

## Demo video

[Homework 04 demo](https://youtu.be/BRNV1zFD2wA)
