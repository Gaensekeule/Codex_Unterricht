<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Buchungen');
$pdo = try_pdo();
$buchungen = [];

if ($pdo) {
    try {
        // TODO 4: Zeige Buchungen mit Kundennamen und Fahrradmodell.
        // Du brauchst JOINs ueber kunden, fahrraeder und buchungen.
        $sqlBuchungen = '';
        $buchungen = query_rows($pdo, $sqlBuchungen);
    } catch (Throwable $e) {
        show_error($e);
    }
}
?>

<h1>Buchungen</h1>
<p class="lead">Hier sollen nicht nur IDs stehen, sondern lesbare Namen und Fahrradmodelle.</p>

<?php if (!$buchungen): ?>
    <div class="todo">Noch keine Buchungen sichtbar. Ergaenze TODO 4 in <code>buchungen.php</code>.</div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kunde</th>
                <th>Fahrrad</th>
                <th>Start</th>
                <th>Ende</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($buchungen as $buchung): ?>
                <tr>
                    <td><?= h($buchung['id']) ?></td>
                    <td><?= h($buchung['kunde']) ?></td>
                    <td><?= h($buchung['fahrrad']) ?></td>
                    <td><?= h($buchung['startdatum']) ?></td>
                    <td><?= h($buchung['enddatum']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php page_footer(); ?>

