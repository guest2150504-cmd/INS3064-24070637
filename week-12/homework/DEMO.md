# OBS walkthrough � about 105 seconds

Prepare a JPEG or PNG of a lamp under 2 MB. Open the app, VS Code and OBS. Use Display Capture at 1080p or 720p, 30 FPS. Check the microphone meter and hide notifications. Do not show passwords or other private windows.

| Time | On screen | Suggested narration |
| --- | --- | --- |
| 0-10 s | Products page in the browser | This is INS3064, Week 12, Homework 12. My name is Nguy?n D?c Th?nh and my student ID is 24070637. This is my product management system. |
| 10-25 s | Add product. Enter Demo Lamp, price -1 and Lighting. Click Save product. | I select an existing category. The form rejects a negative price, so I need to correct it. |
| 25-43 s | Set 29.90. Choose the real image live. Save. Point to the first row and thumbnail. | I upload a photo and save the product. The application checks the file type, extension and size. Here is the new lamp with its image. |
| 43-55 s | Scroll down and select Next. Show page 2. | The list displays ten products per page. This is the second page. |
| 55-70 s | Search for Demo and select Lighting. Click Search. | I can combine a partial name with a category. Both filters stay visible and only my new lamp matches. |
| 70-88 s | Delete Demo Lamp and confirm. Show the success message. | Deleting this product leaves its category intact. If I delete a category instead, ON DELETE SET NULL keeps its products and clears their category references. |
| 88-105 s | In VS Code, scroll through ProductController.php, Upload.php and ProductModel.php. | The controller validates the price and category. The upload helper checks the image and generates a random filename. The model uses prepared statements and calculates the offset for each page. |

## Upload

- Title - INS3064 | W12 | Homework 12 | Product Management System | 24070637
- Description - https://github.com/guest2150504-cmd/INS3064-24070637/tree/main/week-12/homework
- Playlist - INS3064 - 24070637 - Nguy?n D?c Th?nh
- Set both video and playlist to Unlisted or Public. Check playback in a signed-out window.
- Link the video in the root and homework READMEs. Add the playlist URL at the root. Follow the pinned Sheet column headers for repository, playlist and any individual video link. Keep the video file out of Git.
