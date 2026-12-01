<?php

declare(strict_types=1);

$categories = get_categories();
$lots = get_fresh_lots();

$title = "Открытые лоты";
$lots_list = include_template("templates/lots_list.php", compact("title", "lots"));
$content = include_template("pages/home.php", compact("categories", "lots_list"));
$nav_list = include_template("templates/nav_list.php", compact("categories"));
$container = "container";

$layout = include_template("layouts/layout.php", compact("container", "title", "content", "categories", "nav_list"));

print($layout);
