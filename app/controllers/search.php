<?php

declare(strict_types=1);

$search = trim($_GET["search"]);
if ($search === "") {
    $referer = $_SERVER["HTTP_REFERER"] ?? "/";
    header("Location: " . $referer);
    exit;
}

$total_items = count_search_lots($search);
$pages_count = (int)ceil($total_items / COUNT_LOTS_ON_PAGE);

$current_page = max(1, (int)($_GET["page"] ?? 1));
if ($pages_count > 0 && $current_page > $pages_count) {
    $current_page = $pages_count;
}

$offset = ($current_page - 1) * COUNT_LOTS_ON_PAGE;
$pages = get_pagination_items($current_page, $pages_count);

$categories = get_categories();
$lots = $total_items > 0 ? search_lots($search, COUNT_LOTS_ON_PAGE, $offset) : [];

$title = "Результаты поиска по запросу «" . $search . "»";
$lots_list = include_template("templates/lots_list.php", compact("title", "lots"));
$nav_list = include_template("templates/nav_list.php", compact("categories"));
$pagination = include_template("templates/pagination.php", [
    "pages" => $pages,
    "pages_count" => $pages_count,
    "current_page" => $current_page,
    "base_url" => "/search",
    "query_params" => ["search" => $search],
]);

$content = include_template("pages/search.php", compact("nav_list", "lots_list", "pagination"));
$layout = include_template("layouts/layout.php", compact("title", "content", "categories", "nav_list"));

print($layout);
