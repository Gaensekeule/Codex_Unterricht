<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Reparaturen');
$pdo = try_pdo();
$reparaturen = [];

if ($pdo) {
    try {
        // BONUS TODO: Zeige offene Reparaturen mit Fahrradmodell.
        $sqlReparaturen = '';
        $reparaturen = query_rows($pdo, $sqlReparaturen);
    } catch (Throwable $e) {
        show_error($e);
    }
}
?>

<h1>Werkstattliste</h1>
<p class="lead">Bonusaufgabe: Welche Fahrraeder sind noch nicht bereit fuer die Strasse?</p>

<?php if (!$reparaturen): ?>
    <div class="todo">Bonus offen: Lade offene Reparaturen aus <code>reparaturen</code> und <code>fahrraeder</code>.</div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Fahrrad</th>
                <th>Problem</th>
                <th>Kosten</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reparaturen as $rep): ?>
                <tr>
                    <td><?= h($rep['modell']) ?></td>
                    <td><?= h($rep['beschreibung']) ?></td>
                    <td><?= number_format((float)$rep['kosten'], 2, ',', '.') ?> EUR</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php page_footer(); ?>

