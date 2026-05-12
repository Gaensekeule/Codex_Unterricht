<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
page_header('Kunden');
$pdo = try_pdo();
$kunden = [];

if ($pdo) {
    try {
        // TODO 3: Lade alle Kunden, sortiert nach Stadt und Name.
        $sqlKunden = '';
        $kunden = query_rows($pdo, $sqlKunden);
    } catch (Throwable $e) {
        show_error($e);
    }
}
?>

<h1>Kundenliste</h1>
<p class="lead">Die HTML-Tabelle steht schon. Die Daten sollen aus der Tabelle <code>kunden</code> kommen.</p>

<?php if (!$kunden): ?>
    <div class="todo">Die Kundentabelle ist leer. Ergaenze TODO 3 in <code>kunden.php</code>.</div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>E-Mail</th>
                <th>Stadt</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kunden as $kunde): ?>
                <tr>
                    <td><?= h($kunde['id']) ?></td>
                    <td><?= h($kunde['name']) ?></td>
                    <td><?= h($kunde['email']) ?></td>
                    <td><?= h($kunde['stadt']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php page_footer(); ?>

