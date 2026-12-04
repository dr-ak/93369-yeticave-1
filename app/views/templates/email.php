<?php

/**
 * @var string $user_name
 * @var string $lot_name
 * @var string $lot_url
 * @var string $my_bids_url
 */
?>

<h1>Поздравляем с победой</h1>
<p>Здравствуйте, <?= esc($user_name) ?></p>
<p>Ваша ставка для лота <a href="<?= esc($lot_url) ?>"><?= esc($lot_name) ?></a> победила.</p>
<p>Перейдите по ссылке <a href="<?= esc($my_bids_url) ?>">мои ставки</a>,
    чтобы связаться с автором объявления</p>
<small>Интернет-Аукцион "YetiCave"</small>