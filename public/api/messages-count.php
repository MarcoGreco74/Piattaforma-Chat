<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$contatto = (int) ($data['idDestinatario'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT idDestinatario, COUNT(id) AS Conteggio
     FROM tabella_messaggi
     WHERE letto = 0
       AND ricevuto <> 0
       AND idDestinatario = :contatto'
);

$stmt->execute([
    'contatto' => $contatto,
]);

echo json_encode($stmt->fetchAll());
