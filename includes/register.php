<?php
function register_user(PDO $pdo, string $nome, string $cognome, string $username, string $password): array
{
    $nome = trim($nome);
    $cognome = trim($cognome);
    $username = trim($username);
    $password = trim($password);

    if ($nome === '' || $cognome === '' || $username === '' || $password === '') {
        return [
            'success' => false,
            'message' => 'Compila tutti i campi richiesti.',
        ];
    }

    if (!is_strong_password($password)) {
        return [
            'success' => false,
            'message' => 'La password deve avere almeno 8 caratteri, una maiuscola, una minuscola e un numero.',
        ];
    }

    $stmt = $pdo->prepare('SELECT id FROM utenti WHERE username = :username LIMIT 1');
    $stmt->execute([
        'username' => $username,
    ]);

    if ($stmt->fetch()) {
        return [
            'success' => false,
            'message' => 'Username gia registrato.',
        ];
    }

    try {
        $pdo->beginTransaction();

        $stmtInsertUser = $pdo->prepare(
            'INSERT INTO utenti (nome, cognome, username, password)
             VALUES (:nome, :cognome, :username, :password)'
        );

        $stmtInsertUser->execute([
            'nome' => $nome,
            'cognome' => $cognome,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $newUserId = (int) $pdo->lastInsertId();

        $stmtUsers = $pdo->prepare('SELECT id FROM utenti WHERE id <> :newUserId');
        $stmtUsers->execute([
            'newUserId' => $newUserId,
        ]);
        $existingUsers = $stmtUsers->fetchAll();

        $welcomeMessage = $nome . ' ' . $cognome . ' si e aggiunto alla chat';

        $stmtWelcome = $pdo->prepare(
            'INSERT INTO tabella_messaggi (testo, idMittente, idDestinatario, letto, ricevuto)
             VALUES (:testo, :idMittente, :idDestinatario, 0, 1)'
        );

        $stmtContact = $pdo->prepare(
            'INSERT INTO tabella_messaggi (testo, idMittente, idDestinatario, letto, ricevuto)
             VALUES (NULL, :idMittente, :idDestinatario, 1, 0)'
        );

        foreach ($existingUsers as $existingUser) {
            $existingUserId = (int) $existingUser['id'];

            // Messaggio visibile agli utenti gia presenti: il nuovo utente compare tra i contatti.
            $stmtWelcome->execute([
                'testo' => $welcomeMessage,
                'idMittente' => $newUserId,
                'idDestinatario' => $existingUserId,
            ]);

            // Riga tecnica per far vedere al nuovo registrato tutti gli utenti gia presenti.
            $stmtContact->execute([
                'idMittente' => $existingUserId,
                'idDestinatario' => $newUserId,
            ]);
        }

        $pdo->commit();

        return [
            'success' => true,
            'message' => 'Registrazione completata. Ora puoi effettuare il login.',
        ];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return [
            'success' => false,
            'message' => 'Registrazione non riuscita. Riprova.',
        ];
    }
}
?>