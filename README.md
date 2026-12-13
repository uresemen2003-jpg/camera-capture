# Camera Capture

A static GitHub Pages camera demo. Visitors explicitly start the camera, take a photo, preview it, and can download it locally.

## GitHub Pages setup

1. Open **Settings → Pages** in this repository.
2. Under **Build and deployment**, choose **Deploy from a branch**.
3. Select branch **main** and folder **/(root)**, then click **Save**.
4. Wait for the Pages deployment. The site URL is https://uresemen2003-jpg.github.io/camera-capture/

## Important limitation

GitHub Pages hosts static files only. It does not execute PHP and cannot receive/store uploaded photos or send email. The Pages version deliberately keeps the photo in the visitor's browser and offers a local download. The original PHP files remain in the repository for deployment to a PHP-capable server later.

Camera access requires HTTPS and the visitor's explicit browser permission. No automatic capture, background recording, or upload is performed.
