<?php
declare(strict_types=1);

$dataDir = __DIR__ . '/data';
$dbFile = $dataDir . '/radundtat.sqlite';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0777, true);
}

if (file_exists($dbFile)) {
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec(<<<SQL
CREATE TABLE fahrradtypen (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    bezeichnung TEXT NOT NULL UNIQUE
);

CREATE TABLE kunden (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    stadt TEXT NOT NULL
);

CREATE TABLE fahrraeder (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    modell TEXT NOT NULL,
    typ_id INTEGER NOT NULL,
    preis_pro_tag REAL NOT NULL,
    verfuegbar INTEGER NOT NULL DEFAULT 1,
    zustand TEXT NOT NULL,
    FOREIGN KEY (typ_id) REFERENCES fahrradtypen(id)
);

CREATE TABLE buchungen (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kunde_id INTEGER NOT NULL,
    fahrrad_id INTEGER NOT NULL,
    startdatum TEXT NOT NULL,
    enddatum TEXT NOT NULL,
    FOREIGN KEY (kunde_id) REFERENCES kunden(id),
    FOREIGN KEY (fahrrad_id) REFERENCES fahrraeder(id)
);

CREATE TABLE reparaturen (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    fahrrad_id INTEGER NOT NULL,
    beschreibung TEXT NOT NULL,
    kosten REAL NOT NULL,
    erledigt INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (fahrrad_id) REFERENCES fahrraeder(id)
);
SQL);

$typen = ['Citybike', 'E-Bike', 'Gravelbike', 'Mountainbike', 'Lastenrad', 'Rennrad'];
$stmt = $pdo->prepare('INSERT INTO fahrradtypen (bezeichnung) VALUES (?)');
foreach ($typen as $typ) {
    $stmt->execute([$typ]);
}

$kunden = [
    ['Mina Meyer', 'mina.meyer@example.test', 'Recklinghausen'],
    ['Samir Celik', 'samir.celik@example.test', 'Marl'],
    ['Jona Becker', 'jona.becker@example.test', 'Oer-Erkenschwick'],
    ['Aylin Schmitz', 'aylin.schmitz@example.test', 'Recklinghausen'],
    ['Theo Neumann', 'theo.neumann@example.test', 'Herten'],
    ['Nora Wagner', 'nora.wagner@example.test', 'Datteln'],
    ['Malik Hoffmann', 'malik.hoffmann@example.test', 'Marl'],
    ['Lea Koch', 'lea.koch@example.test', 'Castrop-Rauxel'],
];
$stmt = $pdo->prepare('INSERT INTO kunden (name, email, stadt) VALUES (?, ?, ?)');
foreach ($kunden as $kunde) {
    $stmt->execute($kunde);
}

$typId = [];
foreach ($pdo->query('SELECT id, bezeichnung FROM fahrradtypen') as $row) {
    $typId[$row['bezeichnung']] = (int)$row['id'];
}

$fahrraeder = [
    ['Bueroblitz 7', 'Citybike', 11.50, 1, 'frisch geputzt'],
    ['Voltbert 3000', 'E-Bike', 24.90, 1, 'Akku top'],
    ['Kettenkarla', 'Mountainbike', 18.00, 0, 'wartet auf neue Bremse'],
    ['Schotter Sherlock', 'Gravelbike', 21.00, 1, 'bereit fuer Abenteuer'],
    ['Packesel Deluxe', 'Lastenrad', 27.50, 1, 'hat Platz fuer halbe Klasse'],
    ['Sprintomat', 'Rennrad', 29.00, 0, 'Reifen platt'],
    ['E-Mil der Flotte', 'E-Bike', 22.00, 1, 'kleiner Kratzer'],
    ['Campus Cruiser', 'Citybike', 9.50, 1, 'solide'],
    ['Bergfreundin', 'Mountainbike', 19.50, 1, 'neue Kette'],
    ['Kieskoenig', 'Gravelbike', 23.00, 0, 'Schaltung pruefen'],
    ['Familienfrachter', 'Lastenrad', 31.00, 1, 'Kindersitz montiert'],
    ['Rasant Rosi', 'Rennrad', 26.00, 1, 'leicht und schnell'],
];
$stmt = $pdo->prepare('INSERT INTO fahrraeder (modell, typ_id, preis_pro_tag, verfuegbar, zustand) VALUES (?, ?, ?, ?, ?)');
foreach ($fahrraeder as [$modell, $typ, $preis, $verfuegbar, $zustand]) {
    $stmt->execute([$modell, $typId[$typ], $preis, $verfuegbar, $zustand]);
}

$buchungen = [
    [1, 2, '2026-05-03', '2026-05-05'],
    [2, 5, '2026-05-07', '2026-05-07'],
    [4, 1, '2026-05-09', '2026-05-11'],
    [3, 4, '2026-05-10', '2026-05-12'],
    [6, 11, '2026-05-14', '2026-05-16'],
    [8, 12, '2026-05-18', '2026-05-18'],
];
$stmt = $pdo->prepare('INSERT INTO buchungen (kunde_id, fahrrad_id, startdatum, enddatum) VALUES (?, ?, ?, ?)');
foreach ($buchungen as $buchung) {
    $stmt->execute($buchung);
}

$reparaturen = [
    [3, 'Vorderradbremse quietscht wie eine Kreide an der Tafel', 36.50, 0],
    [6, 'Hinterreifen platt', 18.00, 0],
    [10, 'Schaltung springt bei Gang 4', 42.00, 0],
    [2, 'Displayhalterung nachziehen', 12.00, 1],
    [8, 'Klingel ersetzt', 7.50, 1],
];
$stmt = $pdo->prepare('INSERT INTO reparaturen (fahrrad_id, beschreibung, kosten, erledigt) VALUES (?, ?, ?, ?)');
foreach ($reparaturen as $reparatur) {
    $stmt->execute($reparatur);
}

echo "Datenbank wurde erstellt: " . $dbFile . PHP_EOL;

