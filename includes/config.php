<?php
$localDbConfig = __DIR__ . '/db.local.php';

$dbConfig = file_exists($localDbConfig)
    ? require $localDbConfig
    : require __DIR__ . '/db.local.example.php';

// Percorso assoluto della root del progetto
define('BASE_PATH', dirname(__DIR__));

// Percorso pubblico dell'applicazione nel browser
define('BASE_URL', '/Piattaforma%20Chat/public');
define('SITE_NAME', 'Piattaforma chat');
define('CHARSET', 'UTF-8');

// Configurazione database
define('DB_TYPE', 'mysql');
define('DB_CHARSET', 'utf8mb4');
define('DB_HOST', $dbConfig['DB_HOST']);
define('DB_PORT', $dbConfig['DB_PORT']);
define('DB_NAME', $dbConfig['DB_NAME']);
define('DB_USERNAME', $dbConfig['DB_USERNAME']);
define('DB_PASSWORD', $dbConfig['DB_PASSWORD']);

// Configurazione applicazione
define('APP_NAME', 'Piattaforma Chat');

// Modalita sviluppo
define('APP_DEBUG', true);
