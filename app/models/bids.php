<?php

declare(strict_types=1);

function get_bids_by_lot_id(int $id): array
{
    $sql = "SELECT name, amount, bids.created_at
    FROM bids
    JOIN users ON  bids.user_id = users.id
    WHERE lot_id = ?
    ORDER BY bids.created_at DESC";

    $stmt = db_get_prepare_stmt(db_get_link(), $sql, [$id]);
    $bids = db_get_query_result($stmt);

    mysqli_stmt_close($stmt);

    return $bids ?? [];
}

function get_max_bid_by_lot_id(int $id): int
{
    $sql = "SELECT amount
    FROM bids
    WHERE lot_id = ?
    ORDER BY amount DESC, created_at ASC
    LIMIT 1";

    $stmt = db_get_prepare_stmt(db_get_link(), $sql, [$id]);
    $result = db_get_query_result($stmt);
    $max_bid = (int)($result[0]['amount'] ?? 0);

    mysqli_stmt_close($stmt);

    return $max_bid;
}
