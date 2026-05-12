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
