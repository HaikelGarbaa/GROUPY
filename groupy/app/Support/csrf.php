<?php
declare(strict_types=1);

function csrf_token(): string {
    start_session_once();
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): void {
    echo '<input type="hidden" name="_token" value="'.e(csrf_token()).'">';
}

function csrf_verify(): bool {
    start_session_once();
    return isset($_POST['_token']) && hash_equals($_SESSION['_csrf'] ?? '', $_POST['_token']);
}
