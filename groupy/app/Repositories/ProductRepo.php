<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';

function produits_by_vendeur(int $idVendeur): array {
    $sql = "
        SELECT p.id_produit, p.nom, p.description, p.prix AS prix_initial, p.image,
               p.id_vendeur, p.created_at, p.updated_at, c.lib AS categorie
        FROM produit p
        INNER JOIN categorie c ON p.id_categorie_ = c.id_categorie
        WHERE p.id_vendeur = ?
    ";
    $st = db()->prepare($sql);
    $st->execute([$idVendeur]);
    return $st->fetchAll();
}

function produit_insert(array $data, int $idVendeur): bool {
    $st = db()->prepare("
        INSERT INTO produit (id_categorie_, nom, description, prix, image, id_vendeur)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    return $st->execute([
        (int)$data['categorie'],
        $data['nom'],
        $data['description'],
        (float)$data['prix'],
        $data['pic'],
        $idVendeur,
    ]);
}
