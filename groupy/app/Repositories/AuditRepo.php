<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';

function audit_log(?int $idUser, string $action, array $details = []): void {
    $st = db()->prepare("INSERT INTO audit_log (id_user,action,details) VALUES (?,?,?)");
    $st->execute([$idUser, $action, json_encode($details, JSON_UNESCAPED_UNICODE)]);
}
