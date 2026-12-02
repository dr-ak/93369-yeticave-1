<?php

/** @var string $nav_list */
/** @var array $categories */
/** @var array $login_data */
/** @var array $errors */

echo $nav_list

?>

<form class="form container" action="/login" method="post"> <!-- form--invalid -->
    <h2>Вход</h2>
    <div class="form__item <?= isset($errors["email"]) ? FORM_ITEM_INVALID_CLASS : "" ?>"> <!-- form__item--invalid -->
        <label for="email">E-mail <sup>*</sup></label>
        <input id="email" type="text" name="email" placeholder="Введите e-mail" value="<?= esc($login_data["email"] ?? "") ?>">
        <span class="form__error"><?= $errors["email"] ?? "Введите e-mail" ?></span>
    </div>
    <div class="form__item form__item--last <?= isset($errors["password"]) ? FORM_ITEM_INVALID_CLASS : "" ?>">
        <label for="password">Пароль <sup>*</sup></label>
        <input id="password" type="password" name="password" placeholder="Введите пароль">
        <span class="form__error"><?= $errors["password"] ?? "Введите пароль" ?></span>
    </div>
    <button type="submit" class="button">Войти</button>
</form>
