<?php

declare(strict_types=1);

require_guest();

$errors = [];
$login_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_data = $_POST;

    $email = trim($login_data["email"] ?? "");
    $user = false;

    if ($email === "" || mb_strlen($email) > 128 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Введите корректный e-mail";
    } elseif (!($user = get_user_by_email($email))) {
        $errors["email"] = "Пользователя с таким e-mail не существует";
    }

    $password = trim($login_data["password"] ?? "");
    if ($password === "" || mb_strlen($password) > 255) {
        $errors["password"] = "Введите пароль";
    } elseif ($user && !password_verify($password, $user["password_hash"])) {
        $errors["password"] = "Вы ввели неверный пароль";
    }

    if (empty($errors)) {
        unset($user['password_hash']);

        $_SESSION['user'] = $user;
        header('Location: /');
        exit();
    }
}

$categories = get_categories();

$nav_list = include_template("templates/nav_list.php", compact("categories"));
$title = "Вход";

$content = include_template("pages/login.php", compact("categories", "nav_list", "login_data", "errors"));

$layout = include_template("layouts/layout.php", compact("title", "content", "categories", "nav_list"));
print($layout);
