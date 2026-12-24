<?php

declare(strict_types=1);

use Core\Env;

/*
 * Site settings. Values that differ per server (or are secret) come from .env; see .env.example.
 * This file is committed: never put a password or key here.
 */

$env = Env::get('APP_ENV', 'production');
if (!in_array($env, ['production', 'staging', 'local'], true)) {
    throw new RuntimeException('APP_ENV must be production, staging or local');
}

return [
    'app' => [
        'name' => 'The Keys Car Rental',              // shown in the admin and page titles
        'env' => $env,
        'url' => rtrim((string) Env::get('APP_URL', ''), '/'),
        'timezone' => 'America/Antigua',
    ],

    'db' => [
        'host' => Env::get('DB_HOST', 'localhost'),
        'port' => (int) Env::get('DB_PORT', '3306'),
        'name' => Env::get('DB_NAME', ''),
        'user' => Env::get('DB_USER', ''),
        'password' => Env::get('DB_PASSWORD', ''),
    ],

    // Outgoing email (Core\Mail). Outside production every message goes to MAIL_REDIRECT_TO, or only to the log.
    'mail' => [
        'driver' => Env::get('MAIL_DRIVER', 'log'),  // brevo, mail or log
        'from' => Env::get('MAIL_FROM', ''),
        'from_name' => Env::get('MAIL_FROM_NAME', ''),
        'redirect_to' => Env::get('MAIL_REDIRECT_TO', ''),
        'brevo_key' => Env::get('BREVO_API_KEY', ''),
    ],

    'session' => [
        'name' => 'keys_session',                     // shared by the booking flow and the admin
        'idle_seconds' => 8 * 3600,
    ],

    // Who hears about bookings and contact-form messages (comma-separated addresses).
    'notify' => [
        'bookings' => Env::get('BOOKINGS_EMAIL', ''),
        'contact' => Env::get('CONTACT_EMAIL', ''),
    ],

    // Google Analytics (GA4) and Tag Manager, on production only (app/partials/header.php, public/assets/js/analytics.js).
    'analytics' => ['ga' => 'G-E980Y9SHKD', 'gtm' => 'GTM-KKX5JN65'],

    // Outside hosts the browser may use (Core\Response). Only on production, where analytics runs.
    'csp' => $env === 'production' ? [
        'script-src' => ['https://www.googletagmanager.com', 'https://*.googletagmanager.com'],
        'connect-src' => ['https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com'],
        'img-src' => ['https://*.google-analytics.com', 'https://*.googletagmanager.com'],
        'frame-src' => ['https://www.googletagmanager.com'],
    ] : [],

    // Vehicle photos uploaded in the admin: public/uploads/vehicles/<width>/<file>.
    // Saved as AVIF (falls back to WebP/JPEG if the server cannot write it); the original is kept as JPEG.
    'vehicle_photos' => ['widths' => [700], 'max_bytes' => 15 * 1024 * 1024, 'format' => 'avif'],
];
