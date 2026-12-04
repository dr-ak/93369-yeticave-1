<?php

declare(strict_types=1);

function get_categories(): array
{
    $sql = "SELECT * FROM categories";

    $categories = db_get_query_result($sql);

    return $categories;
}
