<?php

function flash(string $key): mixed
{
    $value = $_SESSION[$key] ?? null;

    unset($_SESSION[$key]);

    return $value;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old'][$key] ?? $default;
}

function error(string $key): ?string
{
    return $_SESSION['errors'][$key] ?? null;
}
