<?php
declare(strict_types=1);

/**
 * Зчитує табличні дані з CSV-файлу із заданим роздільником.
 * Перший рядок файлу вважається заголовком таблиці.
 */
function loadCsvTable(string $filePath, string $delimiter = ';'): array
{
    $result = [
        'headers' => [],
        'rows' => [],
        'error' => null,
    ];

    if (!is_readable($filePath)) {
        $result['error'] = 'Не вдалося прочитати файл: ' . basename($filePath);
        return $result;
    }

    $handle = fopen($filePath, 'r');
    if ($handle === false) {
        $result['error'] = 'Помилка відкриття файлу: ' . basename($filePath);
        return $result;
    }

    $lineIndex = 0;
    while (($row = fgetcsv($handle, 0, $delimiter, '"', '\\')) !== false) {
        if ($row === [null] || count($row) === 0) {
            continue;
        }

        if ($lineIndex === 0) {
            // Прибираємо можливий UTF-8 BOM у першій комірці
            $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $row[0]);
            $result['headers'] = array_map('trim', $row);
        } else {
            $result['rows'][] = array_map('trim', $row);
        }
        $lineIndex++;
    }

    fclose($handle);
    return $result;
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$datasets = [
    [
        'title' => 'Навчальні дисципліни семестру',
        'file' => __DIR__ . '/data/courses.csv',
        'rel' => 'data/courses.csv',
    ],
    [
        'title' => 'Розклад лабораторних занять',
        'file' => __DIR__ . '/data/schedule.csv',
        'rel' => 'data/schedule.csv',
    ],
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Виведення таблиць із CSV - Лабораторна робота №4 (Варіант 5)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="wrap">
            <h1>Виведення табличної інформації з CSV-файлів</h1>
            <p class="subtitle">Лабораторна робота №4 (Варіант 5) - PHP <?= h(PHP_VERSION) ?> | <a href="info.php">Переглянути phpinfo()</a></p>
        </div>
    </header>

    <main class="wrap content">
        <?php foreach ($datasets as $item): ?>
            <?php $table = loadCsvTable($item['file'], ';'); ?>
            <section class="panel">
                <div class="panel-head">
                    <h2><?= h($item['title']) ?></h2>
                    <span class="meta">Джерело: <code><?= h($item['rel']) ?></code> (записів: <?= count($table['rows']) ?>)</span>
                </div>

                <?php if ($table['error'] !== null): ?>
                    <p class="error-box"><?= h($table['error']) ?></p>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <?php foreach ($table['headers'] as $headCell): ?>
                                        <th scope="col"><?= h($headCell) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($table['rows'] as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $cell): ?>
                                            <td><?= h($cell) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </main>
</body>
</html>
