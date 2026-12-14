<?php

declare(strict_types=1);

namespace AnatelLibrary;

use AnatelLibrary\Enums\Flash;
use AnatelLibrary\Enums\TypeMessage;

final readonly class Session
{
    public static function start(): void
    {
        session_start();
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $defaultValue = null): mixed
    {
        return $_SESSION[Flash::Tag->value][$key] ?? $_SESSION[$key] ?? $defaultValue;
    }

    public static function all(): array
    {
        return $_SESSION;
    }

    public static function has(string $key): bool
    {
        return (bool) static::get($key);
    }

    public static function del(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function clear()
    {
        $_SESSION = [];
    }

    public static function flash(string $key, mixed $value): void
    {
        $_SESSION[Flash::Tag->value][$key] = $value;
    }

    public static function message(string $text, ?TypeMessage $tipo): void
    {
        static::flash(Flash::Message->value, $text);
        static::flash(Flash::Type->value, $tipo ?? TypeMessage::Success);
    }

    public static function errors(string $text): void
    {
        static::flash(Flash::Errors->value, $text);
    }

    public static function unflash(string $key = ''): void
    {
        if (empty($key)) {
            static::del(Flash::Tag->value);
        }

        unset($_SESSION[Flash::Tag->value][$key]);
    }

    public static function destroy(): void
    {
        static::clear();

        session_destroy();

        static::destroyCookie();
    }

    protected static function destroyCookie(): void
    {
        $cookie = session_get_cookie_params();

        setcookie(
            'PHPSESSID',
            '',
            time() - (60 * 60 * 24),
            $cookie['path'],
            $cookie['domain'],
            $cookie['secure'],
            $cookie['httponly']
        );
    }
}
