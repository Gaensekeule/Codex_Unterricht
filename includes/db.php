<?php
declare(strict_types=1);

/*
 * AUFGABE 0: Datenbankverbindung
 *
 * Ergaenze die Variable $dsn so, dass PHP sich mit der SQLite-Datei verbindet.
 * SQLite braucht in dieser Aufgabe keinen Benutzernamen und kein Passwort,
 * weil die Datenbank eine lokale Datei ist.
 *
 * Tipp: Der Pfad zur Datenbank steht in $dbFile.
 */
function get_pdo(): PDO
{
    $dbFile = __DIR__ . '/../data/radundtat.sqlite';

    // TODO 0: Ersetze den leeren String durch den richtigen SQLite-DSN.
    // Beispielstruktur: 'sqlite:' . $dbFile
    $dsn = '';

    if ($dsn === '') {
        throw new RuntimeException('TODO 0 offen: In includes/db.php fehlt der SQLite-DSN.');
    }

    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    return $pdo;
}

