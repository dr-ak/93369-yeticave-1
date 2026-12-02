<?php

/** @var array $categories List of categories */
/** @var int|null $category_id */

$active_category_id = $category_id ?? 0;

?>

<nav class="nav">
    <ul class="nav__list container">
        <?php foreach ($categories as $category): ?>
            <li class="nav__item <?= (int)$category["id"] === $active_category_id ? "nav__item--current" : "" ?>">
                <a href="/all_lots?category=<?= (int)$category["id"] ?>"><?= esc($category["name"]) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
