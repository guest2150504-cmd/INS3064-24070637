# Homework 13 — Cookies and Sessions

Suggested title **INS3064 - Homework 13 - Cookies and Sessions - Nguyen Duc Thinh - 24070637**

Open the [registration page](http://localhost:8013/INS3064/product_app/public/register) and [Auth.php](product_app/app/core/Auth.php) before recording. Use a disposable password and hide cookie values.

| Time | On screen | Narration |
| --- | --- | --- |
| 0:00–0:23 | Register a new username and email. Pause on the success message. | I’m Nguyen Duc Thinh. For Homework 13, I added accounts to my product catalog. The application checks that both identifiers are unique and stores a password hash. |
| 0:23–0:40 | Log in, open Products and Profile, then log out. | I can sign in with my username or email. My profile shows the registration date and lets me change my email and password. Logging out destroys this session. |
| 0:40–0:55 | Paste [the protected categories URL](http://localhost:8013/INS3064/product_app/public/?s=categories) while signed out. Show the login page. | Even with a direct link, the router requires authentication before it opens a category or product page. |
| 0:55–1:17 | Log back in with Remember me. In DevTools, remove only FORMSTUDIO13 and reload. | This time I selected Remember me. After I remove the session cookie, a valid persistent token restores my login. |
| 1:17–1:50 | Scroll through establish, rememberMe, validateRememberMe and logout in Auth.php. Briefly show UserModel.php. | I regenerate the session ID on login. Only a digest of the random token goes into the database. The browser receives an HttpOnly cookie. On return I verify the digest and expiry and rotate the token. Logging out clears both copies. |

Upload the narrated recording to the class playlist with Unlisted or Public visibility. Check playback while signed out and add the URL to the submission table.
