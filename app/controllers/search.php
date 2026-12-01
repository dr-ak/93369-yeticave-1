<?php

declare(strict_types=1);

$search = trim($_GET["search"]);
if ($search === "") {
    $referer = $_SERVER["HTTP_REFERER"] ?? "/";
    header("Location: " . $referer);
    exit;
}

$total_items = count_search_lots($search);
[$offset, $pagination] = get_pagination($total_items, COUNT_LOTS_ON_PAGE, "/search", ["search" => $search]);

$categories = get_categories();
$lots = $total_items > 0 ? search_lots($search, COUNT_LOTS_ON_PAGE, $offset) : [];

$title = "Результаты поиска по запросу «" . $search . "»";
$lots_list = include_template("templates/lots_list.php", compact("title", "lots"));
$nav_list = include_template("templates/nav_list.php", compact("categories"));

$content = include_template("pages/catalog.php", compact("nav_list", "lots_list", "pagination"));
$layout = include_template("layouts/layout.php", compact("title", "content", "categories", "nav_list"));

print($layout);
