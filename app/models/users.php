<?php

declare(strict_types=1);

function is_user_email_exists(string $email): bool
{
    $sql = 'SELECT id FROM users WHERE email = ? LIMIT 1';
    $rows = db_get_query_result($sql, [$email]);

    return count($rows) > 0;
}

function add_user(array $user_data): int
{
    $sql = "INSERT INTO users (email, name, password_hash, contacts)
            VALUES (?, ?, ?, ?)";

    $new_user_id = db_inc_query_result($sql, [
        $user_data["email"],
        $user_data["name"],
        $user_data["password_hash"],
        $user_data["contacts"],
    ]);

    return $new_user_id;
}

function get_user_by_email(string $email): array
{
    $sql = 'SELECT * FROM users WHERE email = ? LIMIT 1';
    $user = db_get_query_result($sql, [$email]);

    return $user[0] ?? [];
}
