<?php

declare(strict_types=1);

if (!is_auth()) {
    header("Location: /login");
    exit;
}

$user_id = (int)$_SESSION["user"]["id"];
$bids = get_bids_by_user_id($user_id);
$categories = get_categories();

$nav_list = include_template("templates/nav_list.php", compact("categories"));
$title = "Мои ставки";
$content = include_template("pages/my_bids.php", compact("nav_list", "bids", "user_id"));

render_page($content, $title, compact("nav_list"));
