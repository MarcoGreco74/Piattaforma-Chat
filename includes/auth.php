<?php
require_once __DIR__ . '/validations.php';
require_once __DIR__ . '/register.php';

function login_user(PDO $pdo, string $username, string $password): bool
{
    $username = trim($username);
    $password = trim($password);

    if ($username === '' || $password === '') {
        return false;
    }

    $stmt = $pdo->prepare(
        'SELECT id, username, password, nome, cognome
         FROM utenti
         WHERE username = :username
         LIMIT 1'
    );

    $stmt->execute([
        'username' => $username,
    ]);

    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    $passwordOk = password_verify($password, $user['password'])
        || hash('sha256', $password) === $user['password'];

    if (!$passwordOk) {
        return false;
    }

    session_regenerate_id(true);

    $_SESSION['id_contatto'] = $user['id'];
    $_SESSION['myUser'] = $user['username'];
    $_SESSION['myName'] = $user['nome'];
    $_SESSION['mySurname'] = $user['cognome'];

    return true;
}


