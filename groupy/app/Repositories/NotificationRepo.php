<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';

function notify_user(int $idUser, string $type, string $message): void {
    $st = db()->prepare("INSERT INTO notification (id_user,type,message) VALUES (?,?,?)");
    $st->execute([$idUser, $type, $message]);
}

function notifications_for_user(int $idUser): array {
    $st = db()->prepare("SELECT * FROM notification WHERE id_user=? ORDER BY created_at DESC");
    $st->execute([$idUser]); return $st->fetchAll();
}
