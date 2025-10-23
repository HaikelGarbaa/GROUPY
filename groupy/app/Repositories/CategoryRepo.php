<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';

function categories_all(): array {
    return db()->query("SELECT id_categorie, lib FROM categorie ORDER BY lib")->fetchAll();
}

function category_create(int $idGestionnaire, string $lib): bool {
    $st = db()->prepare("INSERT INTO categorie (id_gestionnaire, lib) VALUES (?, ?)");
    return $st->execute([$idGestionnaire, $lib]);
}
