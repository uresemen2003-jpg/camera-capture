<?php
declare(strict_types=1);

/*
 * Set your notification address here, or use the NOTIFY_EMAIL environment variable.
 * Configure PHP mail() or replace it with an authenticated SMTP library for production.
 */
return [
    'notify_email' => getenv('NOTIFY_EMAIL') ?: 'owner@example.com',
];
