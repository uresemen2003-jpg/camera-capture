# Camera Capture

A small PHP website that lets a visitor explicitly start their camera, take a photo, preview it, and consent to uploading it.

## Requirements

- PHP 8.1+
- HTTPS (required by modern browsers for camera access, except localhost)
- Writable `storage/` directory
- PHP `fileinfo` / image metadata support

## Setup

1. Upload the project files to a PHP-enabled HTTPS host.
2. Make `storage/` writable by the PHP process (for example `chmod 750 storage`, adjusting ownership for your host).
3. Set environment variables:
   - `ADMIN_PASSWORD` — a strong administrator password.
   - `NOTIFY_EMAIL` — email address for upload notifications.
4. Configure PHP mail delivery. `mail()` depends on the server's mail transport; for reliable delivery, configure SMTP at the hosting level or integrate a maintained SMTP library.
5. Open `/` to take a photo. Open `/admin.php` to view saved photos.

## Privacy and security

- The camera starts only after the visitor clicks **Включить камеру** and grants browser permission.
- A photo is captured only after the visitor clicks **Сделать снимок**.
- Upload requires a separate unchecked consent checkbox and a confirmation button.
- No audio is recorded.
- Photos are stored under `storage/`; protect that directory at the web-server level. For a production deployment, preferably move it outside the public document root and serve files through an authenticated download endpoint.
- Use HTTPS, a strong unique `ADMIN_PASSWORD`, backups, retention limits, and rate limiting before public deployment.
- Email notification reports that a photo arrived; the photo itself is not attached to email.

## Notes

This starter intentionally does not perform covert capture, automatic capture, or background uploads.
