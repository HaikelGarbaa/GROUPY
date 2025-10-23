<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Support/csrf.php';
require_once __DIR__ . '/../../app/Repositories/ReportRepo.php';
require_once __DIR__ . '/../../app/Repositories/PreventeRepo.php';

function report_form(): void {
    $u = current_user(); if (!$u) redirect('/groupy/public/index.php?page=login');
    $id = (int)($_GET['id'] ?? 0);
    $pr = prevente_find($id);
    if (!$pr || $pr['statut'] !== 'confirmee') redirect('/groupy/public/index.php?page=participations');
    $title = "Signaler un produit";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Report/form.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function report_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=participations');

    $u = current_user(); if (!$u) redirect('/groupy/public/index.php?page=login');
    $idPrevente = (int)($_POST['id_prevente'] ?? 0);
    $motif = trim($_POST['motif'] ?? '');
    if (!$motif) redirect("/groupy/public/index.php?page=report&id={$idPrevente}");

    report_create($idPrevente, (int)$u['id_user'], $motif);
    redirect('/groupy/public/index.php?page=participations');
}
