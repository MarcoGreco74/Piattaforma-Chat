<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/db.php';

$idMitt = (int) ($_POST['idMittente'] ?? 0);
$idDes = (int) ($_POST['idDestinatario'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT CONCAT(utenti.nome, ' ', utenti.cognome) AS nominativo,
            utenti.nome,
            tabella_messaggi.idDestinatario,
            tabella_messaggi.idMittente,
            tabella_messaggi.testo,
            tabella_messaggi.data,
            tabella_messaggi.letto
     FROM tabella_messaggi
     INNER JOIN utenti ON tabella_messaggi.idDestinatario = utenti.id
     WHERE tabella_messaggi.testo IS NOT NULL
       AND (
            (idDestinatario = :idDes AND idMittente = :idMitt)
            OR
            (idDestinatario = :idMitt2 AND idMittente = :idDes2)
       )"
);

$stmt->execute([
    'idDes' => $idDes,
    'idMitt' => $idMitt,
    'idMitt2' => $idMitt,
    'idDes2' => $idDes,
]);

$messages = $stmt->fetchAll();

$stmtUpdate = $pdo->prepare(
    'UPDATE tabella_messaggi
     SET letto = 1, ricevuto = 0
     WHERE idMittente = :idDes'
);

$stmtUpdate->execute([
    'idDes' => $idDes,
]);

echo json_encode($messages);
