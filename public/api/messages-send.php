<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? [];

$newMsg = trim($data['messaggio'] ?? '');
$idMitt = (int) ($data['idContatto'] ?? 0);
$idDes = (int) ($data['idDestin'] ?? 0);

if ($newMsg !== '' && $idMitt > 0 && $idDes > 0) {
    $stmt = $pdo->prepare(
        'INSERT INTO tabella_messaggi (testo, idMittente, idDestinatario, letto, ricevuto)
         VALUES (:testo, :idMittente, :idDestinatario, 0, 1)'
    );

    $stmt->execute([
        'testo' => $newMsg,
        'idMittente' => $idMitt,
        'idDestinatario' => $idDes,
    ]);
}

echo json_encode($data);
