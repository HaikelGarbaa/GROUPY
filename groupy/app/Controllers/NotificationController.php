<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Repositories/NotificationRepo.php';

function notifications_list(): void {
    $u = current_user(); if (!$u) redirect('/groupy/public/index.php?page=login');
    $notifs = notifications_for_user((int)$u['id_user']);
    $title = "Mes notifications";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Notification/list.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}
