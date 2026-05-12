<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Start');
$pdo = try_pdo();
?>

<section class="hero">
    <div>
        <h1>Tour de SQL</h1>
        <p class="lead">Die Fahrradvermietung Rad & Tat hat eine Webseite, eine SQLite-Datenbank und ein Problem: Die wichtigsten SQL-Anweisungen fehlen. Bringt die App wieder ins Rollen.</p>
        <p><a class="button" href="aufgabenblatt.md">Aufgabenblatt oeffnen</a></p>
    </div>
    <img class="hero-image" src="assets/bike-meme.svg" alt="Fahrrad-SQL-Meme">
</section>

<?php if ($pdo): ?>
    <div class="ok"><strong>Datenbankverbindung aktiv.</strong> Die SQL-Aufgaben koennen bearbeitet und getestet werden.</div>
<?php endif; ?>

<section class="grid">
    <article class="card">
        <h2>1. Datenbank verbinden</h2>
        <p>In <code>includes/db.php</code> fehlt der SQLite-DSN fuer PDO.</p>
        <a class="button" href="datenbank_ansehen.php">Hinweise ansehen</a>
    </article>
    <article class="card">
        <h2>2. Dropdown fuellen</h2>
        <p>Die Fahrradtypen sollen aus der Tabelle <code>fahrradtypen</code> geladen werden.</p>
        <a class="button" href="typ_filter.php">Zum Typfilter</a>
    </article>
    <article class="card">
        <h2>3. Tabellen anzeigen</h2>
        <p>Kunden, Buchungen und Reparaturen kommen aus der SQLite-Datenbank.</p>
        <a class="button" href="kunden.php">Kunden laden</a>
    </article>
    <article class="card">
        <h2>4. Statistiken berechnen</h2>
        <p>COUNT, AVG, MAX und SUM machen aus Rohdaten ein Mini-Dashboard.</p>
        <a class="button" href="statistik.php">Statistik bauen</a>
    </article>
</section>

<?php page_footer(); ?>

