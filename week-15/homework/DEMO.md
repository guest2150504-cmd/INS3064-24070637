# Homework 15 | OBS recording guide

**Suggested title** | INS3064 - Homework 15 - jQuery and AJAX - Nguyen Duc Thinh - 24070637

Record the browser and editor with the microphone enabled. Aim for 105 seconds. Sign in before recording so credentials stay off screen. Open Products and dock DevTools at the bottom. In Network, select Fetch/XHR. Prepare [app.js](product_app/public/js/app.js) and [ApiController.php](product_app/app/controllers/ApiController.php) in the editor.

| Time | What to show | Suggested narration |
| --- | --- | --- |
| 0:00–0:12 | Reload Products once with Network visible. Point to categories and products. | I built a product catalog with PHP and jQuery. These two requests load the categories and products when the page opens. |
| 0:12–0:28 | Clear the Network log. Type `lamp` quickly without pressing Enter. Pause, then type a space followed by `x`. Pause again. | The search waits 300 milliseconds after I stop typing. Each pause sends one request. The table changes without a page reload. |
| 0:28–0:42 | Click the first products request with search=lamp. Open Response. Expand the data array in Preview if useful. | PHP returns JSON. The success flag tells me the request worked. Each entry in data includes the product name, category and price. |
| 0:42–0:54 | Restore `lamp`. Choose Furniture, then Lighting. Show the count and click Reset. | The server applies both filters. Furniture has no matching lamps. Lighting brings back all fourteen matches. |
| 0:54–1:16 | Click Add product. Save once with blank fields. Enter `Demo vase`, `18.50`, Objects, and optionally a small PNG. Save. Edit its price, then delete only Demo vase and confirm. | The server returns field errors for missing values. I submit the corrected form with FormData. I can update the price and remove the row without refreshing the page. |
| 1:16–1:37 | In app.js, highlight `setTimeout(loadProducts, 300)`, then the `.done()` handler inside loadProducts. Highlight `products = response.data` and `renderRows()`. Scroll to `cloneNode`, `.text()` and `.appendTo($rows)`. | This timer controls the delay. When the request succeeds, I pass the returned data to the table. I clone the row template, fill in the fields with jQuery and append each row. |
| 1:37–1:45 | Switch to ApiController.php. Show the GET products branch and the send method. | The controller reads the filters, queries the model and returns JSON with an HTTP status code. |

After recording, upload the narrated video, add it to the course playlist and verify access while signed out. Add the video URL to the repository README and check the required links in the class Sheet. Keep the recording out of Git.
