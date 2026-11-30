<?php

declare(strict_types=1);

$search = trim($_GET["search"]);
if ($search === "") {
    $referer = $_SERVER["HTTP_REFERER"] ?? "/";
    header("Location: " . $referer);
    exit;
}

$categories = get_categories();
$lots = search_lots($search);

$title = "Результаты поиска по запросу «" . $search . "»";
$lots_list = include_template("templates/lots_list.php", compact("title", "lots"));
$nav_list = include_template("templates/nav_list.php", compact("categories"));
$content = include_template("pages/search.php", compact("nav_list", "lots_list"));

$layout = include_template("layouts/layout.php", compact("title", "content", "categories", "nav_list"));

print($layout);
