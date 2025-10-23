<?php
declare(strict_types=1);

require_once __DIR__ . '/../Repositories/PreventeRepo.php';
require_once __DIR__ . '/../Repositories/InvoiceRepo.php';
require_once __DIR__ . '/../Repositories/NotificationRepo.php';
require_once __DIR__ . '/../Repositories/AuditRepo.php';

function close_due_preventes(): void {
    $toClose = db()->query("
      SELECT id_prevente FROM prevente
      WHERE statut='en_attente' AND date_limite<=NOW()
    ")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($toClose as $idPrevente) {
        $st = db()->prepare("SELECT nombre_min FROM prevente WHERE id_prevente=?");
        $st->execute([$idPrevente]);
        $min = (int)$st->fetchColumn();

        $count = prevente_count_participants((int)$idPrevente);

        if ($count >= $min) {
            prevente_update_statut((int)$idPrevente, 'confirmee');
            $clients = prevente_clients((int)$idPrevente);
            foreach ($clients as $idClient) {
                invoice_create((int)$idPrevente, (int)$idClient);
                notify_user((int)$idClient, 'vente_confirmee', 'Votre prévente est confirmée. Facture disponible.');
            }
            audit_log(null, 'cloture_confirmee', ['id_prevente' => (int)$idPrevente, 'participants' => $count]);
        } else {
            prevente_update_statut((int)$idPrevente, 'annulee');
            $clients = prevente_clients((int)$idPrevente);
            foreach ($clients as $idClient) {
                notify_user((int)$idClient, 'vente_annulee', 'La prévente est annulée.');
            }
            audit_log(null, 'cloture_annulee', ['id_prevente' => (int)$idPrevente, 'participants' => $count]);
        }
    }
}
