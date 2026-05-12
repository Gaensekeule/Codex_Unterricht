<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function page_header(string $title): void
{
    $nav = [
        'Start' => 'index.php',
        'Typfilter' => 'typ_filter.php',
        'Kunden' => 'kunden.php',
        'Buchungen' => 'buchungen.php',
        'Statistik' => 'statistik.php',
        'Suche' => 'suche.php',
        'Werkstatt' => 'reparaturen.php',
        'DB ansehen' => 'datenbank_ansehen.php',
    ];
    ?>
    <!doctype html>
    <html lang="de">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($title) ?> | Rad & Tat</title>
        <link rel="stylesheet" href="assets/style.css">
    </head>
    <body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand"><span class="brand-mark">R</span><span>Rad & Tat</span></div>
            <nav class="nav" aria-label="Hauptnavigation">
                <?php foreach ($nav as $label => $href): ?>
                    <a href="<?= h($href) ?>"><?= h($label) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
    <main class="page">
    <?php
}

function page_footer(): void
{
    ?>
    </main>
    </body>
    </html>
    <?php
}

function try_pdo(): ?PDO
{
    try {
        return get_pdo();
    } catch (Throwable $e) {
        echo '<div class="todo"><strong>Datenbank noch nicht verbunden.</strong><br>' . h($e->getMessage()) . '</div>';
        return null;
    }
}

function query_rows(PDO $pdo, string $sql, array $params = []): array
{
    if (trim($sql) === '') {
        throw new RuntimeException('Hier fehlt noch eine SQL-Anweisung.');
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function query_one_value(PDO $pdo, string $sql, array $params = []): mixed
{
    if (trim($sql) === '') {
        throw new RuntimeException('Hier fehlt noch eine SQL-Anweisung.');
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function show_error(Throwable $e): void
{
    echo '<div class="todo"><strong>Diese Stelle ist noch Baustelle.</strong><br>' . h($e->getMessage()) . '</div>';
    echo '<img class="meme" src="assets/sql-error.svg" alt="SQL-Fehler Meme">';
}
