<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$page = $_GET['page'] ?? 'access';

$protectedPages = ['chat'];
$publicPages = ['access', 'register'];
$allowedPages = array_merge($protectedPages, $publicPages);

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    $page = 'access';
}

if (!is_logged_in() && in_array($page, $protectedPages, true)) {
    header('Location: index.php?page=access');
    exit;
}

if (is_logged_in() && $page === 'access') {
    header('Location: index.php?page=chat');
    exit;
}

$errorMessage = '';

if ($page === 'access' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = $_POST['myUser'] ?? '';
    $password = $_POST['myPassword'] ?? '';

    if (login_user($pdo, $username, $password)) {
        header('Location: index.php?page=chat');
        exit;
    }

    $errorMessage = 'Username o password errati.';
}

if ($page === 'register' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $old = [
        'nome' => $_POST['nome'] ?? '',
        'cognome' => $_POST['cognome'] ?? '',
        'myUser' => $_POST['myUser'] ?? '',
    ];

    $result = register_user(
        $pdo,
        $_POST['nome'] ?? '',
        $_POST['cognome'] ?? '',
        $_POST['myUser'] ?? '',
        $_POST['myPassword'] ?? ''
    );

    if ($result['success']) {
        header('Location: index.php?page=access&registered=1');
        exit;
    }

    $errorMessage = $result['message'];
}

if ($page === 'access' && ($_GET['registered'] ?? '') === '1') {
    $successMessage = 'Registrazione completata. Ora puoi effettuare il login.';
}

$pageTitle = APP_NAME;
$bodyClass = '';
$extraCss = [];
$extraJs = [];

if ($page === 'access') {
    $pageTitle = 'Login - ' . APP_NAME;
    $bodyClass = 'login-body';
    $extraCss = ['login.css'];
    $loginAction = 'index.php?page=access';
} elseif ($page === 'register') {
    $pageTitle = 'Registrazione - ' . APP_NAME;
    $bodyClass = 'login-body';
    $extraCss = ['login.css'];
    $registerAction = 'index.php?page=register';
} elseif ($page === 'chat') {
    $pageTitle = 'Chat - ' . APP_NAME;
    $bodyClass = 'chat-body';
    $extraCss = ['chatStyle.css'];
    $extraJs = ['chat.js'];
}

require __DIR__ . '/views/layouts/header.php';

if ($page === 'access') {
    require __DIR__ . '/views/login-form.php';
} elseif ($page === 'register') {
    require __DIR__ . '/views/register-form.php';
} elseif ($page === 'chat') {
    require __DIR__ . '/views/chat-page.php';
}

require __DIR__ . '/views/layouts/footer.php';
