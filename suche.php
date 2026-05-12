<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Suche');
$pdo = try_pdo();
$q = trim((string)($_GET['q'] ?? ''));
$treffer = [];

if ($pdo && $q !== '') {
    try {
        // TODO 6: Suche nach Fahrradmodell ODER Fahrradtyp.
        // Nutze den Platzhalter :q und LIKE.
        $sqlSuche = '';
        $treffer = query_rows($pdo, $sqlSuche, ['q' => '%' . $q . '%']);
    } catch (Throwable $e) {
        show_error($e);
    }
}
?>

<h1>Fahrradsuche</h1>
<p class="lead">Suche nach Begriffen wie <code>bike</code>, <code>E-Bike</code>, <code>Lastenrad</code>, <code>Rosi</code> oder <code>Campus</code>.</p>

<form class="form-row" method="get">
    <label>
        Suchbegriff
        <input name="q" value="<?= h($q) ?>" placeholder="z. B. E-Bike">
    </label>
    <button class="button" type="submit">Suchen</button>
</form>

<?php if ($q === ''): ?>
    <div class="todo">Gib einen Suchbegriff ein. Danach muss TODO 6 die Treffer liefern.</div>
<?php elseif (!$treffer): ?>
    <div class="todo">Keine Treffer. Entweder ist der Begriff wirklich nicht vorhanden oder TODO 6 fehlt noch.</div>
    <img class="meme" src="assets/no-results.svg" alt="Keine Treffer Meme">
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Modell</th>
                <th>Typ</th>
                <th>Preis pro Tag</th>
                <th>Zustand</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($treffer as $rad): ?>
                <tr>
                    <td><?= h($rad['id']) ?></td>
                    <td><?= h($rad['modell']) ?></td>
                    <td><?= h($rad['typ']) ?></td>
                    <td><?= number_format((float)$rad['preis_pro_tag'], 2, ',', '.') ?> EUR</td>
                    <td><?= h($rad['zustand']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php page_footer(); ?>

