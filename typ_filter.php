<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Fahrradtypen filtern');
$pdo = try_pdo();
$selectedType = isset($_GET['typ_id']) ? (int)$_GET['typ_id'] : 0;
$typen = [];
$fahrraeder = [];

if ($pdo) {
    try {
        // TODO 1: Lade alle Fahrradtypen alphabetisch.
        $sqlTypen = '';
        $typen = query_rows($pdo, $sqlTypen);
    } catch (Throwable $e) {
        show_error($e);
    }

    if ($selectedType > 0) {
        try {
            // TODO 2: Lade alle Fahrraeder des gewaehlten Typs.
            // Nutze den Platzhalter :typ_id.
            $sqlFahrraeder = '';
            $fahrraeder = query_rows($pdo, $sqlFahrraeder, ['typ_id' => $selectedType]);
        } catch (Throwable $e) {
            show_error($e);
        }
    }
}
?>

<h1>Fahrradtypen filtern</h1>
<p class="lead">Erst sollen die Typen ins Dropdown, danach erscheinen passende Fahrraeder in der Tabelle.</p>

<form class="form-row" method="get">
    <label>
        Fahrradtyp
        <select name="typ_id">
            <option value="0">Bitte waehlen</option>
            <?php foreach ($typen as $typ): ?>
                <option value="<?= h($typ['id']) ?>" <?= (int)$typ['id'] === $selectedType ? 'selected' : '' ?>>
                    <?= h($typ['bezeichnung']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="button" type="submit">Filtern</button>
</form>

<?php if ($pdo && $selectedType === 0): ?>
    <div class="todo">Waehle einen Fahrradtyp. Falls das Dropdown leer ist, fehlt TODO 1.</div>
<?php endif; ?>

<?php if ($selectedType > 0): ?>
    <?php if (!$fahrraeder): ?>
        <div class="todo">Noch keine Fahrraeder gefunden. Entweder gibt es keine Treffer oder TODO 2 ist noch offen.</div>
        <img class="meme" src="assets/no-results.svg" alt="Keine Treffer Meme">
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Modell</th>
                    <th>Typ</th>
                    <th>Preis pro Tag</th>
                    <th>Status</th>
                    <th>Zustand</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fahrraeder as $rad): ?>
                    <tr>
                        <td><?= h($rad['modell']) ?></td>
                        <td><?= h($rad['typ']) ?></td>
                        <td><?= number_format((float)$rad['preis_pro_tag'], 2, ',', '.') ?> EUR</td>
                        <td><?= (int)$rad['verfuegbar'] === 1 ? 'verfuegbar' : 'belegt / Werkstatt' ?></td>
                        <td><?= h($rad['zustand']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<?php page_footer(); ?>

