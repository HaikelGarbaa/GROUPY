<?php
// ---------- Header SAFE (autonome) ----------

// Démarre la session une seule fois
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Title par défaut
$title = isset($title) ? $title : "Groupy - Achats groupés";

// Helpers locaux minimaux (pour éviter les includes manquants)
if (!function_exists('e')) {
    function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
}

// CSRF local compatible avec ton contrôleur (même clé _csrf et champ _token)
if (!function_exists('csrf_field')) {
    function csrf_field(): void {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        echo '<input type="hidden" name="_token" value="'.e($_SESSION['_csrf']).'">';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Votre CSS personnalisé -->
  <link href="/groupy/public/assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/groupy/public/index.php">Groupy 🛒</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto">
        <?php $p = $_GET['page'] ?? 'home'; ?>
        <li class="nav-item"><a class="nav-link<?= ($p==='home'?' active':'') ?>" href="/groupy/public/index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link<?= ($p==='preventes'?' active':'') ?>" href="/groupy/public/index.php?page=preventes">Préventes</a></li>
        <li class="nav-item"><a class="nav-link<?= ($p==='participations'?' active':'') ?>" href="/groupy/public/index.php?page=participations">Mes participations</a></li>
        <li class="nav-item"><a class="nav-link<?= ($p==='mes_produits'?' active':'') ?>" href="/groupy/public/index.php?page=mes_produits">Espace vendeur</a></li>
        <li class="nav-item"><a class="nav-link<?= ($p==='manager_categories'?' active':'') ?>" href="/groupy/public/index.php?page=manager_categories">Gestionnaire</a></li>
      </ul>

      <div class="d-flex gap-2">
        <?php if (empty($_SESSION['connectedUser'])): ?>
          <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">Inscription</button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/groupy/public/index.php?page=register_client">Client</a></li>
              <li><a class="dropdown-item" href="/groupy/public/index.php?page=register_vendeur">Professionnel</a></li>
            </ul>
          </div>
          <a href="/groupy/public/index.php?page=login" class="btn btn-outline-secondary">Connexion</a>
        <?php else: ?>
          <a href="/groupy/public/index.php?page=notifications" class="btn btn-outline-secondary">Notifications</a>
          <form method="post" action="/groupy/public/index.php?page=logout_post" class="d-inline">
            <?php csrf_field(); ?>
            <button class="btn btn-danger">Déconnexion</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="container my-4">
