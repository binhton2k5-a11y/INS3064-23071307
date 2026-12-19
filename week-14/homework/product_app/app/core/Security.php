<?php
declare(strict_types=1);

/**
 * INS3064 Homework 14 - Security Headers Middleware/Helper
 * Author: Hoang Hoa Binh (Student ID: 23071307)
 */
final class Security
{
    public static function sendHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header(
            "Content-Security-Policy: default-src 'self'; "
            . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; "
            . "script-src 'self' https://cdn.jsdelivr.net; "
            . "base-uri 'none'; frame-ancestors 'none'; form-action 'self'"
        );
    }
}
