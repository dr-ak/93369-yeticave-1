<?php

declare(strict_types=1);

require_once APP_PATH . '/services/getwinner.php';

$categories = get_categories();
$lots = get_fresh_lots();

$title = "Открытые лоты";
$lots_list = include_template("templates/lots_list.php", compact("title", "lots"));
$content = include_template("pages/home.php", compact("categories", "lots_list"));

$container = "container";
render_page($content, $title, compact("container", "categories"));
