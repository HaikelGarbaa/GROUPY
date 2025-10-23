<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';

function participate(int $idPrevente, int $idClient): bool {
    $st = db()->prepare("INSERT INTO prevente_participation (id_prevente, id_client) VALUES (?,?)");
    try { return $st->execute([$idPrevente, $idClient]); }
    catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0) === 1062) return false;
        throw $e;
    }
}

function my_participations(int $idClient): array {
    $sql = "
      SELECT pr.*, p.nom, p.description
      FROM prevente_participation pp
      JOIN prevente pr ON pr.id_prevente=pp.id_prevente
      JOIN produit p ON p.id_produit=pr.id_produit
      WHERE pp.id_client=?
      ORDER BY pr.date_limite DESC
    ";
    $st = db()->prepare($sql); $st->execute([$idClient]); return $st->fetchAll();
}
