<?php
declare(strict_types=1);

function start_session_once(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}

function redirect(string $path): void {
    header("Location: {$path}");
    exit;
}

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array {
    start_session_once();
    return $_SESSION['connectedUser'] ?? null;
}

function set_user(array $user): void {
    start_session_once();
    $_SESSION['connectedUser'] = $user;
}

function logout_user(): void {
    start_session_once();
    session_unset();
    session_destroy();
}

function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Méthode non autorisée');
    }
}
