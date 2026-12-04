<?php

declare(strict_types=1);

function get_fresh_lots(): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE expiry_date > ?
            ORDER BY lots.id DESC";

    $lots_list = db_get_query_result($sql, [date('Y-m-d H:i:s')]);

    return $lots_list;
}

function get_lot_by_id(int $id): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, bid_step, seller_id, description, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE lots.id = ?";

    $result = db_get_query_result($sql, [$id]);
    $lot = $result[0] ?? [];

    return $lot;
}


function add_lot(array $lot_data): int
{
    $sql = "INSERT INTO lots (title, description, image_url, start_price, bid_step, expiry_date, category_id, seller_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $new_lot_id = db_inc_query_result($sql, [
        $lot_data["title"],
        $lot_data["description"],
        $lot_data["image_url"],
        $lot_data["start_price"],
        $lot_data["bid_step"],
        $lot_data["expiry_date"],
        $lot_data["category_id"],
        $lot_data["seller_id"],
    ]);

    return $new_lot_id;
}

function count_search_lots(string $query): int
{
    $sql = "SELECT COUNT(*) AS cnt
            FROM lots
            WHERE expiry_date > ? AND MATCH(title, description) AGAINST(?)";

    $result = db_get_query_result($sql, [date("Y-m-d H:i:s"), $query]);

    return (int)($result[0]["cnt"] ?? 0);
}

function search_lots(string $query, int $limit, int $offset): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE expiry_date > ? AND MATCH(title, description) AGAINST(?)
            ORDER BY lots.id DESC
            LIMIT ? OFFSET ?";

    $lots_list = db_get_query_result($sql, [date("Y-m-d H:i:s"), $query, $limit, $offset]);

    return $lots_list;
}

function count_lots_by_category(int $category_id): int
{
    $sql = "SELECT COUNT(*) AS cnt
            FROM lots
            WHERE expiry_date > ? AND category_id = ?";

    $result = db_get_query_result($sql, [date('Y-m-d H:i:s'), $category_id]);
    $row = $result[0] ?: [];

    return (int)($row['cnt'] ?? 0);
}

function get_lots_by_category(int $category_id, int $limit, int $offset): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE expiry_date > ? AND category_id = ?
            ORDER BY lots.created_at DESC, lots.id DESC
            LIMIT ? OFFSET ?";

    $lots_list = db_get_query_result($sql, [date('Y-m-d H:i:s'), $category_id, $limit, $offset]);

    return $lots_list;
}

function get_expired_lots_without_winner(): array
{
    $sql = "SELECT id, title
            FROM lots
            WHERE buyer_id IS NULL AND expiry_date <= ?";

    $expired_lots = db_get_query_result($sql, [date('Y-m-d H:i:s')]);

    return $expired_lots;
}

function set_lot_winner(int $lot_id, int $winner_id): bool
{
    $sql = "UPDATE lots SET buyer_id = ? WHERE id = ?";

    return db_upd_query_result($sql, [$winner_id, $lot_id]);
}
