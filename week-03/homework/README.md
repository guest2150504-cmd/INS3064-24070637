# Week 03 — Homework 03: Registration and survey

## Task

Carry validated registration details through a survey and a summary page.

## Files

| File | Purpose |
| --- | --- |
| [register.php](register.php) | Registration and field validation |
| [survey.php](survey.php) | Language, experience and interests |
| [summary.php](summary.php) | Escaped answers and session reset |
| [style.css](style.css) | Shared layout |

## How to run

1. Place the repository in C:/xampp/htdocs/INS3064-24070637 and start Apache in XAMPP.
2. Open http://localhost/INS3064-24070637/week-03/homework/register.php

## What I built

The forms show field-level errors, retain valid answers and let the user start over.

## What I learned

- POST carries submitted values.
- A session preserves answers across redirects.
- Escaping text prevents HTML input from becoming page markup.

## Problems and how I solved them

A direct visit to the summary can skip required fields. The page checks both session entries before rendering.

## Demo video

[Homework 03 demo](https://youtu.be/jrCcJvod3kk)
