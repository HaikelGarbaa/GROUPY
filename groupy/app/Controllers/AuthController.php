<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Support/csrf.php';
require_once __DIR__ . '/../../app/Repositories/UserRepo.php';

function auth_login_view(?string $error=null): void {
    $title = "Connexion";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Auth/login.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function auth_login_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=login');

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['motdepasse'] ?? '';

    $u = user_find_by_email($email);
    if (!$u || !password_verify($password, $u['motdepasse'])) {
        auth_login_view("Email ou mot de passe invalide.");
        return;
    }

    set_user($u);
    redirect('/groupy/public/index.php');
}

function auth_register_client_view(?string $error=null): void {
    $title = "Inscription client";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Auth/register_client.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function auth_register_client_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=register_client');

    $data = [
        'nom'        => trim($_POST['nom'] ?? ''),
        'prenom'     => trim($_POST['prenom'] ?? ''),
        'adresse'    => trim($_POST['adresse'] ?? ''),
        'phone'      => trim($_POST['phone'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'motdepasse' => $_POST['motdepasse'] ?? '',
    ];
    if (user_find_by_email($data['email'])) {
        auth_register_client_view("Email déjà utilisé.");
        return;
    }
    $id = user_create($data);
    client_attach($id);
    $u = user_find_by_id($id);
    set_user($u);
    redirect('/groupy/public/index.php');
}

function auth_register_vendeur_view(?string $error=null): void {
    $title = "Inscription vendeur";
    require __DIR__ . '/../../views/Layout/header.php';
    require __DIR__ . '/../../views/Auth/register_vendeur.php';
    require __DIR__ . '/../../views/Layout/footer.php';
}

function auth_register_vendeur_post(): void {
    require_post();
    if (!csrf_verify()) redirect('/groupy/public/index.php?page=register_vendeur');

    $data = [
        'nom'        => trim($_POST['nom'] ?? ''),
        'prenom'     => trim($_POST['prenom'] ?? ''),
        'adresse'    => trim($_POST['adresse'] ?? ''),
        'phone'      => trim($_POST['phone'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'motdepasse' => $_POST['motdepasse'] ?? '',
        'nom_entreprise'    => trim($_POST['nom_entreprise'] ?? ''),
        'siret'             => trim($_POST['siret'] ?? ''),
        'adresse_entreprise'=> trim($_POST['adresse_entreprise'] ?? ''),
        'email_pro'         => trim($_POST['email_pro'] ?? ''),
    ];
    if (user_find_by_email($data['email'])) {
        auth_register_vendeur_view("Email déjà utilisé.");
        return;
    }
    $id = user_create($data);
    vendeur_attach($id, $data);
    $u = user_find_by_id($id);
    set_user($u);
    redirect('/groupy/public/index.php');
}

function auth_logout_post(): void {
    require_post();
    if (csrf_verify()) logout_user();
    redirect('/groupy/public/index.php');
}
