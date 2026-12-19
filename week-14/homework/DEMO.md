# Homework 14 — Security Methods

Suggested title **INS3064 - Homework 14 - Security Methods - Nguyen Duc Thinh - 24070637**

Register a separate local account and sign in at [Form Studio](http://localhost:8014/INS3064/product_app/). Open the following files in the editor before recording.

| Time | On screen | Narration |
| --- | --- | --- |
| 0:00–0:15 | Open Products and search for lamp. | I’m Nguyen Duc Thinh. For Homework 14, I reviewed the product catalog. First I’ll show a normal request and then how the server responds when the form token is missing. |
| 0:15–0:40 | Compare [the original controller entry point](../../week-12/homework/product_app/public/index.php) with [Auth.php](product_app/app/core/Auth.php) and [Csrf.php](product_app/app/core/Csrf.php). | My earlier catalog redirected invalid submissions with a flash message. The updated version checks every POST before dispatch. It compares a session token with the hidden field and returns HTTP 403 if verification fails. |
| 0:40–1:08 | On your local Products page, right-click the search box and select Inspect. In that search form only, select the hidden input named csrf_token and press Delete. Click Search. Show the 403 page. | I removed the token from my local search form. The server rejected the request before the controller ran. This same check protects account changes and product updates. |
| 1:08–1:30 | Navigate back to [Products](http://localhost:8014/INS3064/product_app/public/?s=products). In Network, reload and open the document’s Response Headers. Show Security.php. | This response restricts scripts to the same origin, blocks framing and prevents MIME sniffing. |
| 1:30–1:50 | Scroll through RateLimiter.php, Upload.php and the [checklist](SECURITY_CHECKLIST.md). | After five failed logins from one IP in fifteen minutes, the app shows a retry time. It also checks image content and size before saving a file under a random name. |

Use OBS with narration. Check playback while signed out after uploading to the course playlist and link the video in the submission table.
