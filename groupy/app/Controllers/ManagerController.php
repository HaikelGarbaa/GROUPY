<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Support/csrf.php';
require_once __DIR__ . '/../../app/Repositories/UserRepo.php';
require_once __DIR__ . '/../../app/Repositories/CategoryRepo.php';

function manager_categories(): void {
    $u = current_user(); if (!$u) redirect('/groupy/public/index.php?page=login');
    if (detect_role((int)$u['id_user']) !== 'gestionnaire') redirect('/groupy/public/index.php');

    if ($_SERVER['REQUEST_METHOD']==='POST') {
        if (csrf_verify()) {
            $lib = trim($_POST['lib'] ?? '');
            if ($lib) category_create((int)$u['id_user'], $lib);
        }
        redirect('/groupy/public/index.php?page=manager_categories');
    }

    $cats = categories_all();
    $title = "Catégories";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Manager/categories.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function manager_vendors(): void {
    $u = current_user(); if (!$u) redirect('/groupy/public/index.php?page=login');
    if (detect_role((int)$u['id_user']) !== 'gestionnaire') redirect('/groupy/public/index.php');

    if (isset($_POST['unblock']) && csrf_verify()) {
        $idVendeur = (int)$_POST['unblock'];
        db()->prepare("UPDATE vendeur SET est_bloque=0 WHERE id_user=?")->execute([$idVendeur]);
    }

    $vendors = db()->query("
      SELECT v.id_user, u.nom, u.prenom, v.nom_entreprise, v.est_bloque
      FROM vendeur v JOIN utilisateur u ON u.id_user=v.id_user
      ORDER BY v.est_bloque DESC, v.nom_entreprise
    ")->fetchAll();

    $title = "Vendeurs";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Manager/vendors.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}
