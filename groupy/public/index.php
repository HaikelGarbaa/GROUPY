<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Support/helpers.php';
require_once __DIR__ . '/../app/Support/csrf.php';
require_once __DIR__ . '/../app/Repositories/UserRepo.php';
require_once __DIR__ . '/../app/Repositories/CategoryRepo.php';
require_once __DIR__ . '/../app/Repositories/ProductRepo.php';
require_once __DIR__ . '/../app/Repositories/PreventeRepo.php';

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/ProductController.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';

require_once __DIR__ . '/../app/Controllers/ParticipationController.php';
require_once __DIR__ . '/../app/Controllers/NotificationController.php';
require_once __DIR__ . '/../app/Controllers/ReportController.php';
require_once __DIR__ . '/../app/Controllers/ManagerController.php';

start_session_once();

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'login':                 auth_login_view(); break;
    case 'login_post':            auth_login_post(); break;
    case 'register_client':       auth_register_client_view(); break;
    case 'register_client_post':  auth_register_client_post(); break;
    case 'register_vendeur':      auth_register_vendeur_view(); break;
    case 'register_vendeur_post': auth_register_vendeur_post(); break;
    case 'logout_post':           auth_logout_post(); break;

    case 'mes_produits':          product_list_for_vendeur(); break;
    case 'product_create':        product_create_form(); break;
    case 'product_create_post':   product_create_post(); break;
    case 'mes_preventes':         prevente_list_for_vendeur(); break;
    case 'prevente_create_post':  prevente_create_post(); break;

    case 'preventes':             public_preventes_list(); break;
    case 'prevente':              public_prevente_show(); break;
    case 'participate_post':      participate_post(); break;
    case 'participations':        my_participations_view(); break;

    case 'notifications':         notifications_list(); break;

    case 'report':                report_form(); break;
    case 'report_post':           report_post(); break;

    case 'manager_categories':    manager_categories(); break;
    case 'manager_vendors':       manager_vendors(); break;

    case 'admin_login':           admin_login_view(); break;
    case 'admin_login_post':      admin_login_post(); break;
    case 'admin_dashboard':       admin_dashboard_view(); break;

    case 'home':
    default:
        $title = "Accueil - Groupy";
        require __DIR__ . '/../views/Layout/header.php';
        echo '<div class="d-flex gap-2 flex-wrap">';
        echo '<a class="btn btn-outline-primary" href="/groupy/public/index.php?page=login">Connexion</a>';
        echo '<a class="btn btn-primary" href="/groupy/public/index.php?page=register_client">Inscription client</a>';
        echo '<a class="btn btn-success" href="/groupy/public/index.php?page=register_vendeur">Inscription vendeur</a>';
        echo '<a class="btn btn-warning" href="/groupy/public/index.php?page=preventes">Voir les préventes</a>';
        echo '</div>';
        require __DIR__ . '/../views/Layout/footer.php';
}
