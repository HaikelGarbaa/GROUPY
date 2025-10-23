<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Support/csrf.php';
require_once __DIR__ . '/../../app/Repositories/ProductRepo.php';
require_once __DIR__ . '/../../app/Repositories/CategoryRepo.php';
require_once __DIR__ . '/../../app/Repositories/PreventeRepo.php';
require_once __DIR__ . '/../../app/Repositories/UserRepo.php';

function product_list_for_vendeur(): void {
    $u = current_user();
    if (!$u) redirect('/groupy/public/index.php?page=login');

    $role = detect_role((int)$u['id_user']);
    if ($role !== 'vendeur') redirect('/groupy/public/index.php');

    $produits = produits_by_vendeur((int)$u['id_user']);
    $title = "Mes produits";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Product/list_vendeur.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function product_create_form(): void {
    $u = current_user();
    if (!$u) redirect('/groupy/public/index.php?page=login');

    $role = detect_role((int)$u['id_user']);
    if ($role !== 'vendeur') redirect('/groupy/public/index.php');

    $categories = categories_all();
    $title = "Nouveau produit";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Product/create.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function product_create_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=product_create');

    $u = current_user();
    if (!$u) redirect('/groupy/public/index.php?page=login');

    $role = detect_role((int)$u['id_user']);
    if ($role !== 'vendeur') redirect('/groupy/public/index.php');

    $data = [
        'categorie'   => (int)($_POST['id_categorie'] ?? 0),
        'nom'         => trim($_POST['nom'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'prix'        => (float)($_POST['prix'] ?? 0),
        'pic'         => trim($_POST['image'] ?? ''),
    ];

    if (!$data['categorie'] || !$data['nom'] || !$data['prix']) {
        $error = "Champs obligatoires manquants.";
        $categories = categories_all();
        $title = "Nouveau produit";
        require __DIR__ . '/../../views/Layout/header.php';
        require __DIR__ . '/../../views/Product/create.php';
        require __DIR__ . '/../../views/Layout/footer.php';
        return;
    }

    $ok = produit_insert($data, (int)$u['id_user']);
    if (!$ok) {
        $error = "Erreur lors de l'ajout du produit.";
        $categories = categories_all();
        $title = "Nouveau produit";
        require __DIR__ . '/../../views/Layout/header.php';
        require __DIR__ . '/../../views/Product/create.php';
        require __DIR__ . '/../../views/Layout/footer.php';
        return;
    }
    redirect('/groupy/public/index.php?page=mes_produits');
}

function prevente_create_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=mes_produits');

    $u = current_user();
    if (!$u) redirect('/groupy/public/index.php?page=login');
    $role = detect_role((int)$u['id_user']);
    if ($role !== 'vendeur') redirect('/groupy/public/index.php');

    $d = [
        'date_limite'    => $_POST['date_limite'] ?? '',
        'nombre_minimum' => (int)($_POST['nombre_minimum'] ?? 0),
        'prix_prevente'  => (float)($_POST['prix_prevente'] ?? 0),
        'id_produit'     => (int)($_POST['id_produit'] ?? 0),
    ];
    if (!$d['date_limite'] || !$d['nombre_minimum'] || !$d['prix_prevente'] || !$d['id_produit']) {
        redirect('/groupy/public/index.php?page=mes_produits');
    }
    $d['statut'] = 'en_attente';
    prevente_create($d);
    redirect('/groupy/public/index.php?page=mes_preventes');
}

function prevente_list_for_vendeur(): void {
    $u = current_user();
    if (!$u) redirect('/groupy/public/index.php?page=login');
    $role = detect_role((int)$u['id_user']);
    if ($role !== 'vendeur') redirect('/groupy/public/index.php');

    $preventes = preventes_by_vendeur((int)$u['id_user']);
    $title = "Mes préventes";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Product/preventes_vendeur.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}
