# Week 01 — Homework 01: Personal portfolio

## Task

Render a student profile using PHP variables and embedded CSS.

## Files

| File | Purpose |
| --- | --- |
| [portfolio.php](portfolio.php) | Profile data, responsive layout and timestamp |

## How to run

1. Place the repository in C:/xampp/htdocs/INS3064-24070637 and start Apache in XAMPP.
2. Open http://localhost/INS3064-24070637/week-01/homework/portfolio.php

## What I built

The profile shows two education entries, four skill levels and three interests.

## What I learned

- A variable can supply both the title and the heading.
- A foreach loop renders one row per skill.
- The date format d M Y, H:i uses a 24-hour clock.

## Problems and how I solved them

A server can use a different time zone. Setting Asia/Ho_Chi_Minh before calling date() keeps the displayed time local.

## Demo video

[Homework 01 demo](https://youtu.be/X8xzS3LD8n0)
