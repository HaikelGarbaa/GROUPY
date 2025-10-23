<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Support/csrf.php';
require_once __DIR__ . '/../../app/Repositories/UserRepo.php';

function admin_login_view(?string $error=null): void {
    $title = "Connexion Admin";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Admin/login.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function admin_login_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=admin_login');

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['motdepasse'] ?? '';

    $u = user_find_by_email($email);
    if (!$u || !password_verify($password, $u['motdepasse'])) {
        admin_login_view("Identifiants invalides.");
        return;
    }
    $role = detect_role((int)$u['id_user']);
    if ($role !== 'admin') {
        admin_login_view("Accès refusé. Vous n'êtes pas administrateur.");
        return;
    }
    set_user($u);
    redirect('/groupy/public/index.php?page=admin_dashboard');
}

function admin_dashboard_view(): void {
    $u = current_user();
    if (!$u) redirect('/groupy/public/index.php?page=admin_login');
    $role = detect_role((int)$u['id_user']);
    if ($role !== 'admin') redirect('/groupy/public/index.php');

    $title = "Dashboard Admin";
    require __DIR__ . '/../../views/Layout/header.php';
    echo '<h1>Bienvenue sur le dashboard admin</h1>';
    require __DIR__ . '/../../views/Layout/footer.php';
}
