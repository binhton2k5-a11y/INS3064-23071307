<?php
declare(strict_types=1);

/**
 * INS3064 Homework 14 - Dedicated CSRF Token Helper
 * Author: Hoang Hoa Binh (Student ID: 23071307)
 */
final class Csrf
{
    private const SESSION_KEY = 'csrf';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    public static function rotate(): string
    {
        $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        return $_SESSION[self::SESSION_KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf" value="' . e(self::token()) . '">';
    }

    public static function validate(?string $submitted): bool
    {
        if (!is_string($submitted) || $submitted === '') {
            return false;
        }
        $expected = $_SESSION[self::SESSION_KEY] ?? '';
        return is_string($expected) && $expected !== '' && hash_equals($expected, $submitted);
    }
}
