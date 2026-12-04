<?php

declare(strict_types=1);

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

$expired_lots = get_expired_lots_without_winner();

if (!empty($expired_lots)) {
    $dsn = 'smtp://localhost:1025';
    $mailer = new Mailer(Transport::fromDsn($dsn));

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $base_url = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');

    foreach ($expired_lots as $lot) {
        $lot_id = (int)$lot['id'];
        $winner = get_winning_bid_by_lot_id($lot_id);

        if (!empty($winner)) {
            set_lot_winner($lot_id, (int)$winner['user_id']);

            $email_content = include_template('templates/email.php', [
                'user_name' => $winner['user_name'],
                'lot_name' => $lot['title'],
                'lot_url' => $base_url . '/lot?id=' . $lot_id,
                'my_bids_url' => $base_url . '/my_bids.php',
            ]);

            $message = (new Email())
                ->from('keks@phpdemo.ru')
                ->to($winner['user_email'])
                ->subject('Ваша ставка победила')
                ->html($email_content);

            $mailer->send($message);
        }
    }
}
