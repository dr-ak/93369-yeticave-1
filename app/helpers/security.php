<?php

declare(strict_types=1);

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function is_auth(): bool
{
    return isset($_SESSION['user']);
}

function get_auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_auth(): void
{
    if (!is_auth()) {
        render_error_page(403);
    }
}

function require_guest(): void
{
    if (is_auth()) {
        render_error_page(403);
    }
}
