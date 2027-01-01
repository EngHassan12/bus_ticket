<?php
// Hal PDO connection oo dhammaan Models-ku isticmaalaan
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO('mysql:host=localhost;dbname=bus_ticket_mvc;charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
