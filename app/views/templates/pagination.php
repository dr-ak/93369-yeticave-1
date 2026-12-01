<?php

/** @var array $pages */
/** @var int $pages_count */
/** @var int $current_page */
/** @var string $base_url */
/** @var array $query_params */

?>
<?php if ($pages_count > 1): ?>
    <ul class="pagination-list">
        <li class="pagination-item pagination-item-prev">
            <?php if ($current_page > 1): ?>
                <a href="<?= $base_url ?>?<?= http_build_query(array_merge($query_params, ["page" => $current_page - 1])) ?>">Назад</a>
            <?php else: ?>
                <a>Назад</a>
            <?php endif; ?>
        </li>

        <?php foreach ($pages as $page): ?>
            <?php if ($page === "..."): ?>
                <li class="pagination-item">
                    <a>...</a>
                </li>
            <?php elseif ($page === $current_page): ?>
                <li class="pagination-item pagination-item-active">
                    <a><?= $page ?></a>
                </li>
            <?php else: ?>
                <li class="pagination-item">
                    <a href="<?= $base_url ?>?<?= http_build_query(array_merge($query_params, ["page" => $page])) ?>"><?= $page ?></a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>

        <li class="pagination-item pagination-item-next">
            <?php if ($current_page < $pages_count): ?>
                <a href="<?= $base_url ?>?<?= http_build_query(array_merge($query_params, ["page" => $current_page + 1])) ?>">Вперед</a>
            <?php else: ?>
                <a>Вперед</a>
            <?php endif; ?>
        </li>
    </ul>
<?php endif; ?>
