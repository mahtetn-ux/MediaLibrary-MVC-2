<?php

namespace App\Helper;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header("Location: index.php?page=login");
            exit;
        }
    }
}
