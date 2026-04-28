<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$contatto = trim($data['nome'] ?? '');
$destinatario = (int) ($data['idDestinatario'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT CONCAT(utenti.nome, ' ', utenti.cognome) AS nominativo,
            utenti.nome,
            tabella_messaggi.idMittente,
            tabella_messaggi.idDestinatario,
            tabella_messaggi.testo,
            tabella_messaggi.data,
            SUM(tabella_messaggi.ricevuto) AS singolo_conteggio
     FROM utenti
     INNER JOIN tabella_messaggi ON utenti.id = tabella_messaggi.idMittente
     WHERE tabella_messaggi.idDestinatario = :destinatario
       AND utenti.nome LIKE :contatto
     GROUP BY tabella_messaggi.idMittente
     ORDER BY singolo_conteggio DESC"
);

$stmt->execute([
    'destinatario' => $destinatario,
    'contatto' => '%' . $contatto . '%',
]);

echo json_encode($stmt->fetchAll());
