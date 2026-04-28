<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['id_contatto']) && isset($_SESSION['myUser']);
}

?>
