<?php

declare(strict_types=1);

function get_view_time(array $remaining_time): string
{
    $hours_str = str_pad((string)$remaining_time[HOURS], 2, "0", STR_PAD_LEFT);
    $mins_str = str_pad((string)$remaining_time[MINS], 2, "0", STR_PAD_LEFT);
    return $hours_str . " : " . $mins_str;
}

function format_price(int $price, bool $is_show_sigla = true): string
{
    return sprintf("%s%s", number_format(ceil($price), 0, '', ' '), $is_show_sigla ? " &#8381;" : "");
}

/**
 * Возвращает корректную форму множественного числа
 * Ограничения: только для целых чисел
 *
 * Пример использования:
 * $remaining_minutes = 5;
 * echo "Я поставил таймер на {$remaining_minutes} " .
 *     get_noun_plural_form(
 *         $remaining_minutes,
 *         'минута',
 *         'минуты',
 *         'минут'
 *     );
 * Результат: "Я поставил таймер на 5 минут"
 *
 * @param int $number Число, по которому вычисляем форму множественного числа
 * @param string $one Форма единственного числа: яблоко, час, минута
 * @param string $two Форма множественного числа для 2, 3, 4: яблока, часа, минуты
 * @param string $many Форма множественного числа для остальных чисел
 *
 * @return string Рассчитанная форма множественнго числа
 */
function get_noun_plural_form (int $number, string $one, string $two, string $many): string
{
    $number = (int) $number;
    $mod10 = $number % 10;
    $mod100 = $number % 100;

    switch (true) {
        case ($mod100 >= 11 && $mod100 <= 20):
            return $many;

        case ($mod10 > 5):
            return $many;

        case ($mod10 === 1):
            return $one;

        case ($mod10 >= 2 && $mod10 <= 4):
            return $two;

        default:
            return $many;
    }
}

function format_bid_time(string $date): string
{
    $timestamp = strtotime($date);
    $diff = time() - $timestamp;

    if ($diff < 60) {
        return "Только что";
    }

    if ($diff < 3600) {
        $minutes = (int)floor($diff / 60);
        return $minutes . " " . get_noun_plural_form($minutes, "минуту", "минуты", "минут") . " назад";
    }

    if ($diff < 86400) {
        $hours = (int)floor($diff / 3600);
        return $hours . " " . get_noun_plural_form($hours, "час", "часа", "часов") . " назад";
    }

    if (date("Y-m-d", $timestamp) === date("Y-m-d", strtotime("-1 day"))) {
        return "Вчера в " . date("H:i", $timestamp);
    }

    return date("d.m.y в H:i", $timestamp);
}

