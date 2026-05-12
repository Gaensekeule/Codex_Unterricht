<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Datenbank ansehen');
?>

<h1>Datenbank ansehen</h1>
<p class="lead">Die Datenbank ist eine SQLite-Datei. Sie braucht keinen Server, keinen Benutzernamen und kein Passwort.</p>

<section class="grid">
    <article class="card">
        <h2>Datei</h2>
        <p><code>data/radundtat.sqlite</code></p>
        <p class="small">Wenn die Datei fehlt, rufe einmal <code>setup_database.php</code> im Browser auf.</p>
    </article>
    <article class="card">
        <h2>Empfohlen</h2>
        <p>DB Browser for SQLite zeigt Tabellen, Spalten, Daten und eigene SQL-Abfragen sehr uebersichtlich.</p>
    </article>
    <article class="card">
        <h2>Online-Viewer</h2>
        <p>Viele Online-Tools koennen keine fertige .sqlite-Datei lesen. Nutze dort lieber <code>sql/radundtat_dump.sql</code> und fuehre den SQL-Text aus.</p>
    </article>
</section>

<section class="panel" style="margin-top:18px">
    <h2>Tabellenmodell</h2>
    <table>
        <thead>
            <tr>
                <th>Tabelle</th>
                <th>Wichtige Spalten</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>fahrradtypen</td><td>id, bezeichnung</td></tr>
            <tr><td>fahrraeder</td><td>id, modell, typ_id, preis_pro_tag, verfuegbar, zustand</td></tr>
            <tr><td>kunden</td><td>id, name, email, stadt</td></tr>
            <tr><td>buchungen</td><td>id, kunde_id, fahrrad_id, startdatum, enddatum</td></tr>
            <tr><td>reparaturen</td><td>id, fahrrad_id, beschreibung, kosten, erledigt</td></tr>
        </tbody>
    </table>
</section>

<section class="panel" style="margin-top:18px">
    <h2>Connector-Hinweis</h2>
    <p>In PHP wird SQLite in dieser Aufgabe mit PDO verbunden. Die DSN-Zeichenkette beginnt mit <code>sqlite:</code> und danach folgt der Dateipfad.</p>
</section>

<section class="panel" style="margin-top:18px">
    <h2>Online importieren</h2>
    <p>Wenn ein Online SQLite Tool beim Oeffnen von <code>radundtat.sqlite</code> einen Fehler zeigt, kopiere den Inhalt von <code>sql/radundtat_dump.sql</code> in das SQL-Fenster und fuehre ihn aus.</p>
</section>

<?php page_footer(); ?>
