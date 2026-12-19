# Week 09 — Homework 09: Robust calculator

## Task

Handle invalid calculations with PHP exceptions and preserve successful results.

## Files

| File | Purpose |
| --- | --- |
| [calculator.php](calculator.php) | Form, arithmetic, exception handling and session history |
| [.htaccess](.htaccess) | Apache access rule for the error log |

## How to run

1. Place the repository in C:/xampp/htdocs/INS3064-24070637 and start Apache in XAMPP.
2. Open http://localhost/INS3064-24070637/week-09/homework/calculator.php

Run 10 / 3, then 10 / 0 and abc + 5. Check the history and inspect the local error log in an editor. Apache needs directory write access and must honor the included .htaccess rule.

## What I built

The calculator formats division to four decimal places, keeps a history and records errors in a local log.

## What I learned

- Input validation runs before arithmetic.
- Different exception classes distinguish input and arithmetic errors.
- Session data can survive a form submission.

## Problems and how I solved them

A zero divisor would interrupt division or modulo. Both operations check the second value and show a correction before calculating.

## Demo video

[Homework 09 demo](https://youtu.be/IRXWvaA65_k)
