<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/Db.php';
require_once __DIR__ . '/PreventeRepo.php';
require_once __DIR__ . '/NotificationRepo.php';

function report_create(int $idPrevente, int $idClient, string $motif): bool {
    $st = db()->prepare("
      SELECT 1
      FROM prevente pr
      JOIN prevente_participation pp ON pp.id_prevente=pr.id_prevente AND pp.id_client=?
      WHERE pr.id_prevente=? AND pr.statut='confirmee'
    ");
    $st->execute([$idClient, $idPrevente]);
    if (!$st->fetch()) return false;

    $ins = db()->prepare("INSERT INTO signalement (id_prevente,id_client,motif) VALUES (?,?,?)");
    $ins->execute([$idPrevente, $idClient, $motif]);

    $total = prevente_count_participants($idPrevente);
    $st2 = db()->prepare("SELECT COUNT(*) FROM signalement WHERE id_prevente=?");
    $st2->execute([$idPrevente]);
    $sign = (int)$st2->fetchColumn();

    if ($total > 0 && ($sign / $total) >= 0.5) {
        $idVendeur = prevente_get_vendeur($idPrevente);
        db()->prepare("UPDATE vendeur SET est_bloque=1 WHERE id_user=?")->execute([$idVendeur]);

        notify_user($idVendeur, 'vendeur_bloque', 'Votre compte vendeur a été bloqué suite à des signalements.');
        $gest = db()->query("SELECT id_user FROM gestionnaire WHERE est_actif=1")->fetchAll(PDO::FETCH_COLUMN);
        $insn = db()->prepare("INSERT INTO notification (id_user,type,message) VALUES (?,?,?)");
        foreach ($gest as $g) { $insn->execute([(int)$g, 'vendeur_bloque', 'Un vendeur vient d’être bloqué. Intervention requise.']); }
    }
    return true;
}
