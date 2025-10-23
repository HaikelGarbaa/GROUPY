<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Support/csrf.php';
require_once __DIR__ . '/../../app/Repositories/PreventeRepo.php';
require_once __DIR__ . '/../../app/Repositories/ParticipationRepo.php';
require_once __DIR__ . '/../../app/Repositories/InvoiceRepo.php';

function public_preventes_list(): void {
    $list = preventes_public_open();
    $title = "Préventes en cours";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Participation/public_list.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function public_prevente_show(): void {
    $id = (int)($_GET['id'] ?? 0);
    $pr = prevente_find($id);
    if (!$pr) redirect('/groupy/public/index.php?page=preventes');

    $st = db()->prepare("SELECT p.*, c.lib AS categorie
                         FROM produit p
                         JOIN categorie c ON c.id_categorie=p.id_categorie_
                         WHERE p.id_produit=?");
    $st->execute([$pr['id_produit']]);
    $produit = $st->fetch();

    $participants = prevente_count_participants($id);
    $title = "Prévente : " . ($produit['nom'] ?? '');
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Participation/show.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function participate_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=preventes');

    $u = current_user();
    if (!$u) redirect('/groupy/public/index.php?page=login');

    $idPrevente = (int)($_POST['id_prevente'] ?? 0);
    $pr = prevente_find($idPrevente);
    if (!$pr || $pr['statut'] !== 'en_attente' || strtotime($pr['date_limite']) <= time()) {
        redirect('/groupy/public/index.php?page=preventes');
    }

    participate($idPrevente, (int)$u['id_user']);
    redirect("/groupy/public/index.php?page=prevente&id={$idPrevente}");
}

function my_participations_view(): void {
    $u = current_user(); if (!$u) redirect('/groupy/public/index.php?page=login');
    $list = my_participations((int)$u['id_user']);
    $invoices = invoices_for_client((int)$u['id_user']);
    $title = "Mes participations";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Participation/my_participations.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}
