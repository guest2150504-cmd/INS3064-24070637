# Homework 14 — Security Methods

Nguyễn Đức Thịnh · 24070637 · INS3064

Security audit of the product catalog. [Assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-14/homework.html)

## Run on Windows

With Node.js 20+ and XAMPP in `C:\xampp`, double-click **start.cmd** and leave the window open. The launcher uses PHP on port 8014 and a separate local MariaDB instance on port 13314. It loads the schema on first use and keeps data in the ignored `.runtime` folder. There is no manual import for this option. Press Enter in the launcher window to stop the services it started.

Open [Form Studio](http://localhost:8014/INS3064/product_app/) and select **Create an account**. Choose a new demo password. Each week's database is independent.

## Project files

- [PHP application and standard Apache setup](product_app/)
- [Database schema and sample catalog](product_app/sql/schema.sql)
- [Security checklist](SECURITY_CHECKLIST.md)
- [OBS walkthrough and English narration](DEMO.md)

Homework 14 demo — recording pending.
