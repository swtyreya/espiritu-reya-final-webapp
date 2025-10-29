<?php

session_start();

function is_logged_in(): bool {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /iLoveVet/pages/login.php');
        exit;
    }
}

function require_role(array $roles): void {
    require_login();
    $userRole = $_SESSION['user']['role'] ?? '';
    if (!in_array($userRole, $roles, true)) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}
