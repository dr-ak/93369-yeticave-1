<?php

declare(strict_types=1);

$_SESSION = [];

if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

header('Location: /');
exit();
