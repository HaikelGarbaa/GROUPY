<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';
require_once __DIR__ . '/PreventeRepo.php';

function invoice_create(int $idPrevente, int $idClient): void {
    $idVendeur = prevente_get_vendeur($idPrevente);
    $idProduit = prevente_get_produit($idPrevente);
    $montant   = prevente_get_prix($idPrevente);
    $st = db()->prepare("
        INSERT IGNORE INTO facture (id_prevente, id_produit, id_client, id_vendeur, montant)
        VALUES (?,?,?,?,?)
    ");
    $st->execute([$idPrevente, $idProduit, $idClient, $idVendeur, $montant]);
}

function invoices_for_client(int $idClient): array {
    $sql = "
      SELECT f.*, p.nom
      FROM facture f
      JOIN produit p ON p.id_produit=f.id_produit
      WHERE f.id_client=?
      ORDER BY f.date_facture DESC
    ";
    $st = db()->prepare($sql); $st->execute([$idClient]); return $st->fetchAll();
}
