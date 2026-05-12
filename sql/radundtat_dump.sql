DROP TABLE IF EXISTS reparaturen;
DROP TABLE IF EXISTS buchungen;
DROP TABLE IF EXISTS fahrraeder;
DROP TABLE IF EXISTS kunden;
DROP TABLE IF EXISTS fahrradtypen;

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

INSERT INTO fahrradtypen (id, bezeichnung) VALUES
(1, 'Citybike'),
(2, 'E-Bike'),
(3, 'Gravelbike'),
(4, 'Mountainbike'),
(5, 'Lastenrad'),
(6, 'Rennrad');

INSERT INTO kunden (id, name, email, stadt) VALUES
(1, 'Mina Meyer', 'mina.meyer@example.test', 'Recklinghausen'),
(2, 'Samir Celik', 'samir.celik@example.test', 'Marl'),
(3, 'Jona Becker', 'jona.becker@example.test', 'Oer-Erkenschwick'),
(4, 'Aylin Schmitz', 'aylin.schmitz@example.test', 'Recklinghausen'),
(5, 'Theo Neumann', 'theo.neumann@example.test', 'Herten'),
(6, 'Nora Wagner', 'nora.wagner@example.test', 'Datteln'),
(7, 'Malik Hoffmann', 'malik.hoffmann@example.test', 'Marl'),
(8, 'Lea Koch', 'lea.koch@example.test', 'Castrop-Rauxel');

INSERT INTO fahrraeder (id, modell, typ_id, preis_pro_tag, verfuegbar, zustand) VALUES
(1, 'Bueroblitz 7', 1, 11.50, 1, 'frisch geputzt'),
(2, 'Voltbert 3000', 2, 24.90, 1, 'Akku top'),
(3, 'Kettenkarla', 4, 18.00, 0, 'wartet auf neue Bremse'),
(4, 'Schotter Sherlock', 3, 21.00, 1, 'bereit fuer Abenteuer'),
(5, 'Packesel Deluxe', 5, 27.50, 1, 'hat Platz fuer halbe Klasse'),
(6, 'Sprintomat', 6, 29.00, 0, 'Reifen platt'),
(7, 'E-Mil der Flotte', 2, 22.00, 1, 'kleiner Kratzer'),
(8, 'Campus Cruiser', 1, 9.50, 1, 'solide'),
(9, 'Bergfreundin', 4, 19.50, 1, 'neue Kette'),
(10, 'Kieskoenig', 3, 23.00, 0, 'Schaltung pruefen'),
(11, 'Familienfrachter', 5, 31.00, 1, 'Kindersitz montiert'),
(12, 'Rasant Rosi', 6, 26.00, 1, 'leicht und schnell');

INSERT INTO buchungen (id, kunde_id, fahrrad_id, startdatum, enddatum) VALUES
(1, 1, 2, '2026-05-03', '2026-05-05'),
(2, 2, 5, '2026-05-07', '2026-05-07'),
(3, 4, 1, '2026-05-09', '2026-05-11'),
(4, 3, 4, '2026-05-10', '2026-05-12'),
(5, 6, 11, '2026-05-14', '2026-05-16'),
(6, 8, 12, '2026-05-18', '2026-05-18');

INSERT INTO reparaturen (id, fahrrad_id, beschreibung, kosten, erledigt) VALUES
(1, 3, 'Vorderradbremse quietscht wie eine Kreide an der Tafel', 36.50, 0),
(2, 6, 'Hinterreifen platt', 18.00, 0),
(3, 10, 'Schaltung springt bei Gang 4', 42.00, 0),
(4, 2, 'Displayhalterung nachziehen', 12.00, 1),
(5, 8, 'Klingel ersetzt', 7.50, 1);
