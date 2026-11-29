<?php

declare(strict_types=1);

/**
 * Подключает шаблон, передает туда данные и возвращает итоговый HTML контент
 * @param string $name Путь к файлу шаблона относительно папки templates
 * @param array $data Ассоциативный массив с данными для шаблона
 * @return string Итоговый HTML
 */
function include_template(string $name, array $data = []): string
{
    $name = APP_PATH . '/views/' . ltrim($name, '/');
    $result = '';

    if (!is_readable($name)) {
        return $result;
    }

    ob_start();
    extract($data);
    require $name;

    $result = ob_get_clean();

    return $result;
}

function render_error_page(int $err): void
{
    http_response_code($err);
    $error = (string)$err;
    $title = 'Ошибка ' . $error;
    $categories = get_categories();
    $nav_list = include_template("templates/nav_list.php", compact("categories"));
    $content = include_template("errors/" . $error . ".php", compact("nav_list"));
    $layout = include_template("layouts/layout.php", compact("title", "content", "categories", "nav_list"));

    print($layout);
    exit;
}
