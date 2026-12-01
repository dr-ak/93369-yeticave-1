<?php

declare(strict_types=1);

$category_id = filter_input(INPUT_GET, "category", FILTER_VALIDATE_INT);
$categories = get_categories();

$categories_by_id = array_column($categories, null, "id");
$current_category = $categories_by_id[$category_id] ?? null;

if (!$current_category) {
    render_error_page(404);
}

$total_items = count_lots_by_category($category_id);
[$offset, $pagination] = get_pagination($total_items, COUNT_LOTS_ON_PAGE, "/all-lots", ["category" => $category_id]);

$lots = $total_items > 0 ? get_lots_by_category($category_id, COUNT_LOTS_ON_PAGE, $offset) : [];

$title = "Все лоты в категории «" . $current_category["name"] . "»";
$lots_list = include_template("templates/lots_list.php", compact("title", "lots"));
$nav_list = include_template("templates/nav_list.php", compact("categories", "category_id"));

$content = include_template("pages/catalog.php", compact("nav_list", "lots_list", "pagination"));
$layout = include_template("layouts/layout.php", compact("title", "content", "categories", "nav_list"));

print($layout);
