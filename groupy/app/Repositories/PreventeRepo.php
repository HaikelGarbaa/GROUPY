<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';

function prevente_create(array $d): int {
    $st = db()->prepare("
        INSERT INTO prevente (id_produit, date_limite, nombre_min, statut, prix_prevente)
        VALUES (?, ?, ?, 'en_attente', ?)
    ");
    $st->execute([(int)$d['id_produit'], $d['date_limite'], (int)$d['nombre_minimum'], (float)$d['prix_prevente']]);
    return (int)db()->lastInsertId();
}

function preventes_by_vendeur(int $idVendeur): array {
    $sql = "
      SELECT pr.*, p.nom, p.description
      FROM prevente pr
      JOIN produit p ON p.id_produit=pr.id_produit
      WHERE p.id_vendeur=?
      ORDER BY pr.date_limite DESC
    ";
    $st = db()->prepare($sql); $st->execute([$idVendeur]); return $st->fetchAll();
}

function prevente_find(int $idPrevente): ?array {
    $st = db()->prepare("SELECT * FROM prevente WHERE id_prevente=?");
    $st->execute([$idPrevente]);
    $row = $st->fetch(); return $row ?: null;
}

function prevente_find_by_produit(int $idProduit): ?array {
    $st = db()->prepare("SELECT * FROM prevente WHERE id_produit=? AND statut='en_attente' ORDER BY date_limite DESC LIMIT 1");
    $st->execute([$idProduit]); $r=$st->fetch(); return $r?:null;
}

function preventes_public_open(): array {
    $sql = "
      SELECT pr.*, p.nom, p.description, c.lib AS categorie
      FROM prevente pr
      JOIN produit p ON p.id_produit=pr.id_produit
      JOIN categorie c ON c.id_categorie=p.id_categorie_
      JOIN vendeur v ON v.id_user=p.id_vendeur
      WHERE pr.statut='en_attente' AND pr.date_limite>NOW() AND v.est_bloque=0
      ORDER BY pr.date_limite ASC
    ";
    return db()->query($sql)->fetchAll();
}

function prevente_update_statut(int $idPrevente, string $statut): bool {
    $st = db()->prepare("UPDATE prevente SET statut=? WHERE id_prevente=?");
    return $st->execute([$statut, $idPrevente]);
}

function prevente_count_participants(int $idPrevente): int {
    $st = db()->prepare("SELECT COUNT(*) FROM prevente_participation WHERE id_prevente=?");
    $st->execute([$idPrevente]); return (int)$st->fetchColumn();
}

function prevente_clients(int $idPrevente): array {
    $st = db()->prepare("SELECT id_client FROM prevente_participation WHERE id_prevente=?");
    $st->execute([$idPrevente]); return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
}

function prevente_get_vendeur(int $idPrevente): int {
    $sql = "SELECT p.id_vendeur
            FROM prevente pr JOIN produit p ON p.id_produit=pr.id_produit
            WHERE pr.id_prevente=?";
    $st = db()->prepare($sql); $st->execute([$idPrevente]);
    return (int)$st->fetchColumn();
}

function prevente_get_produit(int $idPrevente): int {
    $st = db()->prepare("SELECT id_produit FROM prevente WHERE id_prevente=?");
    $st->execute([$idPrevente]); return (int)$st->fetchColumn();
}

function prevente_get_prix(int $idPrevente): float {
    $st = db()->prepare("SELECT prix_prevente FROM prevente WHERE id_prevente=?");
    $st->execute([$idPrevente]); return (float)$st->fetchColumn();
}
