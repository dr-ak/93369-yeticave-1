<?php

/** @var array $categories */
/** @var string $lots_list */

?>
<section class="promo">
    <h2 class="promo__title">Нужен стафф для катки?</h2>
    <p class="promo__text">На нашем интернет-аукционе ты найдёшь самое эксклюзивное сноубордическое и горнолыжное снаряжение.</p>
    <ul class="promo__list">
        <!--заполните этот список из массива категорий-->
        <?php foreach ($categories as $category): ?>
            <li class="promo__item promo__item--<?= esc($category["code"]) ?>">
                <a class="promo__link" href="/all_lots?category=<?= (int)$category["id"] ?>"><?= esc($category["name"]) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?= $lots_list ?>
