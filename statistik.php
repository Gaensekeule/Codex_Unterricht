<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Statistik');
$pdo = try_pdo();
$stats = [
    'kunden' => null,
    'fahrraeder' => null,
    'avg_preis' => null,
    'teuerstes' => null,
    'offene_reparaturen' => null,
    'offene_kosten' => null,
];

if ($pdo) {
    try {
        // TODO 5a: Wie viele Kunden gibt es?
        $sqlKunden = '';
        $stats['kunden'] = query_one_value($pdo, $sqlKunden);

        // TODO 5b: Wie viele Fahrraeder gibt es?
        $sqlFahrraeder = '';
        $stats['fahrraeder'] = query_one_value($pdo, $sqlFahrraeder);

        // TODO 5c: Was ist der durchschnittliche Tagespreis?
        $sqlDurchschnitt = '';
        $stats['avg_preis'] = query_one_value($pdo, $sqlDurchschnitt);

        // TODO 5d: Welches Fahrrad ist am teuersten?
        $sqlTeuerstes = '';
        $stats['teuerstes'] = query_one_value($pdo, $sqlTeuerstes);

        // TODO 5e: Wie viele Reparaturen sind noch offen?
        $sqlOffen = '';
        $stats['offene_reparaturen'] = query_one_value($pdo, $sqlOffen);

        // TODO 5f: Wie teuer sind alle offenen Reparaturen zusammen?
        $sqlKosten = '';
        $stats['offene_kosten'] = query_one_value($pdo, $sqlKosten);
    } catch (Throwable $e) {
        show_error($e);
    }
}
?>

<h1>Mini-Dashboard</h1>
<p class="lead">Jetzt werden aus Tabellenwerten Kennzahlen. Aggregatfunktionen sind hier deine Gangschaltung.</p>

<section class="grid">
    <article class="card">
        <h2>Kunden</h2>
        <div class="stat"><?= h($stats['kunden'] ?? '?') ?></div>
    </article>
    <article class="card">
        <h2>Fahrraeder</h2>
        <div class="stat"><?= h($stats['fahrraeder'] ?? '?') ?></div>
    </article>
    <article class="card">
        <h2>Durchschnittspreis</h2>
        <div class="stat"><?= $stats['avg_preis'] === null ? '?' : h(number_format((float)$stats['avg_preis'], 2, ',', '.')) . ' EUR' ?></div>
    </article>
    <article class="card">
        <h2>Teuerstes Rad</h2>
        <div class="stat" style="font-size:1.45rem"><?= h($stats['teuerstes'] ?? '?') ?></div>
    </article>
    <article class="card">
        <h2>Offene Reparaturen</h2>
        <div class="stat"><?= h($stats['offene_reparaturen'] ?? '?') ?></div>
    </article>
    <article class="card">
        <h2>Offene Kosten</h2>
        <div class="stat"><?= $stats['offene_kosten'] === null ? '?' : h(number_format((float)$stats['offene_kosten'], 2, ',', '.')) . ' EUR' ?></div>
    </article>
</section>

<div class="todo">Wenn hier Fragezeichen stehen, sind TODO 5a bis 5f noch offen.</div>

<?php page_footer(); ?>

