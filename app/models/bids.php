<?php

declare(strict_types=1);

function get_bids_by_lot_id(int $id): array
{
    $sql = "SELECT bids.user_id, name, amount, bids.created_at
            FROM bids
            JOIN users ON bids.user_id = users.id
            WHERE lot_id = ?
            ORDER BY bids.created_at DESC";

    $stmt = db_get_prepare_stmt(db_get_link(), $sql, [$id]);
    $bids = db_get_query_result($stmt);

    mysqli_stmt_close($stmt);

    return $bids;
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
    $max_bid = (int)($result['amount'] ?? 0);

    mysqli_stmt_close($stmt);

    return $max_bid;
}

function add_bid(array $bid_data): int
{
    $link = db_get_link();

    $sql = "INSERT INTO bids (amount, user_id, lot_id)
            VALUES (?, ?, ?)";

    $stmt = db_get_prepare_stmt($link, $sql, [
        $bid_data["amount"],
        $bid_data["user_id"],
        $bid_data["lot_id"],
    ]);

    mysqli_stmt_execute($stmt);
    $new_bid_id = (int)mysqli_insert_id($link);

    mysqli_stmt_close($stmt);

    return $new_bid_id;
}

function get_bids_by_user_id(int $user_id): array
{
    $sql = "SELECT
                bids.amount,
                bids.created_at,
                lots.id AS lot_id,
                lots.title,
                lots.image_url,
                lots.expiry_date,
                lots.buyer_id,
                categories.name AS category_name,
                users.contacts AS seller_contacts
            FROM bids
            JOIN lots ON bids.lot_id = lots.id
            JOIN categories ON lots.category_id = categories.id
            JOIN users ON lots.seller_id = users.id
            WHERE bids.user_id = ?
            ORDER BY bids.created_at DESC";

    $stmt = db_get_prepare_stmt(db_get_link(), $sql, [$user_id]);
    $bids = db_get_query_result($stmt);

    mysqli_stmt_close($stmt);

    return $bids;
}
