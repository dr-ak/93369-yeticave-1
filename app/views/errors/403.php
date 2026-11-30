<?php

/** @var string $nav_list */

echo $nav_list

?>
<section class="lot-item container">
    <h2>403 Доступ запрещен</h2>
    <p>Доступ для <?= is_auth() ? "" : "не" ?>зарегистрированного пользователя запрещен</p>
</section>