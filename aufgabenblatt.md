# Arbeitsauftrag: Rad & Tat

Die Webseite der Fahrradvermietung **Rad & Tat** ist fast fertig.
Leider fehlen die SQL-Anweisungen in mehreren PHP-Dateien.

## Ziel

Ergaenze die TODO-Stellen, damit Dropdowns, Tabellen, Suche und Statistik funktionieren.

## Reihenfolge

1. `includes/db.php`: Datenbankverbindung mit PDO und SQLite herstellen.
2. `typ_filter.php`: Fahrradtypen laden und Fahrraeder nach Typ filtern.
3. `kunden.php`: Kundentabelle aus der Datenbank fuellen.
4. `buchungen.php`: Buchungen mit Kunden und Fahrraedern per JOIN anzeigen.
5. `statistik.php`: Kennzahlen mit COUNT, AVG, MAX und SUM berechnen.
6. `suche.php`: Suchfunktion mit LIKE bauen.
7. Bonus: `reparaturen.php`: Offene Reparaturen mit Fahrradmodell anzeigen.

## Datenbank ansehen

Die SQLite-Datei liegt hier:

`data/radundtat.sqlite`

Das Schema liegt zusaetzlich als Textdatei in `sql/schema.sql`.
Wenn ein Online SQLite Tool die Datei nicht oeffnen kann, nutzt `sql/radundtat_dump.sql`.
Diese Datei kann in ein SQL-Fenster kopiert und ausgefuehrt werden.

Empfohlene Werkzeuge:

- DB Browser for SQLite
- Online SQLite Viewer nur mit dieser fiktiven Unterrichtsdatenbank

## Hinweis

SQLite nutzt in dieser Aufgabe keinen Datenbankserver, keinen Benutzernamen und kein Passwort.
Die Datenbank ist eine Datei.
