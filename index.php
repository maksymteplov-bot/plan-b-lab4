<?php
declare(strict_types=1);

/**
 * Парсинг рядка цілих чисел, розділених комами або пробілами.
 *
 * @return array{values: int[], error: string}
 */
function parseIntArray(string $raw, string $label): array
{
    $trimmed = trim($raw);
    if ($trimmed === '') {
        return ['values' => [], 'error' => $label . ': введіть хоча б одне ціле число.'];
    }

    $parts = preg_split('/[\s,;]+/', $trimmed, -1, PREG_SPLIT_NO_EMPTY);
    if ($parts === false || count($parts) === 0) {
        return ['values' => [], 'error' => $label . ': не вдалося розпізнати елементи масиву.'];
    }

    $result = [];
    foreach ($parts as $part) {
        if (!preg_match('/^-?\d+$/', $part)) {
            return [
                'values' => [],
                'error' => $label . ': значення «' . $part . '» не є цілим числом.'
            ];
        }
        $result[] = (int) $part;
    }

    return ['values' => $result, 'error' => ''];
}

/**
 * Реверс масиву за допомогою циклу foreach (без використання array_reverse).
 *
 * @param int[] $items
 * @return int[]
 */
function reverseArrayWithForeach(array $items): array
{
    $reversed = [];
    foreach ($items as $value) {
        array_unshift($reversed, $value);
    }
    return $reversed;
}

/**
 * Форматування масиву для виведення у вигляді рядка.
 *
 * @param int[] $items
 */
function formatArray(array $items): string
{
    return '[' . implode(', ', $items) . ']';
}

$defaultArray1 = [4, 7, 2, 7, 9, 4, 12, 5];
$defaultArray2 = [5, 1, 9, 5, 3, 12, 8, 1];

$rawArray1 = implode(', ', $defaultArray1);
$rawArray2 = implode(', ', $defaultArray2);
$array1 = $defaultArray1;
$array2 = $defaultArray2;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? (string) $_POST['action'] : 'process';

    if ($action === 'random') {
        $array1 = [];
        $array2 = [];
        for ($i = 0; $i < 8; $i++) {
            $array1[] = random_int(1, 12);
            $array2[] = random_int(1, 12);
        }
        $rawArray1 = implode(', ', $array1);
        $rawArray2 = implode(', ', $array2);
    } elseif ($action === 'reset') {
        $array1 = $defaultArray1;
        $array2 = $defaultArray2;
        $rawArray1 = implode(', ', $array1);
        $rawArray2 = implode(', ', $array2);
    } else {
        $rawArray1 = isset($_POST['array1']) ? (string) $_POST['array1'] : '';
        $rawArray2 = isset($_POST['array2']) ? (string) $_POST['array2'] : '';

        $parsed1 = parseIntArray($rawArray1, 'Масив 1');
        $parsed2 = parseIntArray($rawArray2, 'Масив 2');

        if ($parsed1['error'] !== '') {
            $errors[] = $parsed1['error'];
        }
        if ($parsed2['error'] !== '') {
            $errors[] = $parsed2['error'];
        }

        if (count($errors) === 0) {
            $array1 = $parsed1['values'];
            $array2 = $parsed2['values'];
        }
    }
}

// 1. Прибираємо всі елементи, що дублюються, з кожного масиву
$unique1 = array_values(array_unique($array1));
$unique2 = array_values(array_unique($array2));

// 2. Підрахунок дублюючих елементів двох масивів
$duplicatesIn1 = count($array1) - count($unique1);
$duplicatesIn2 = count($array2) - count($unique2);
$commonBetweenArrays = array_values(array_intersect($unique1, $unique2));
$commonCount = count($commonBetweenArrays);

// 3. Зливаємо два масиви в один, прибираючи всі значення, що дублюються
$mergedRaw = array_merge($array1, $array2);
$mergedUnique = array_values(array_unique($mergedRaw));
$totalDuplicatesRemoved = count($mergedRaw) - count($mergedUnique);

// 4. Змінюємо місцями значення об'єднаного масиву за допомогою циклу foreach
$reversedMerged = reverseArrayWithForeach($mergedUnique);
$reversedArray1 = reverseArrayWithForeach($unique1);
$reversedArray2 = reverseArrayWithForeach($unique2);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обробка масивів на PHP - Лабораторна робота №4 (Варіант 7)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="page-header">
        <div class="container">
            <p class="lab-label">Лабораторна робота №4 &middot; Варіант 7 &middot; PHP</p>
            <h1>Операції з двома цілочисленними масивами</h1>
            <nav class="main-nav" aria-label="Навігація по сторінках застосунку">
                <ul>
                    <li><a href="index.php" class="active">Головна (Варіант 7)</a></li>
                    <li><a href="info.php" target="_blank" rel="noopener noreferrer">Перевірка сервера (phpinfo)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <section class="card" aria-labelledby="input-heading">
            <h2 id="input-heading">Вхідні цілочисленні масиви</h2>
            <p class="subtitle-text">
                Введіть елементи двох цілочисленних масивів через кому або пробіл, згенеруйте випадкові набори або використайте значення за замовчуванням.
            </p>

            <?php if (count($errors) > 0): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Перевірте коректність введення:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="index.php" class="array-form">
                <div class="fields-grid">
                    <div class="field-group">
                        <label for="array1">Масив 1 (цілі числа)</label>
                        <input
                            type="text"
                            id="array1"
                            name="array1"
                            value="<?= htmlspecialchars($rawArray1, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="Наприклад: 4, 7, 2, 7, 9, 4, 12, 5"
                            required
                        >
                    </div>
                    <div class="field-group">
                        <label for="array2">Масив 2 (цілі числа)</label>
                        <input
                            type="text"
                            id="array2"
                            name="array2"
                            value="<?= htmlspecialchars($rawArray2, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="Наприклад: 5, 1, 9, 5, 3, 12, 8, 1"
                            required
                        >
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="process" class="btn btn-primary">Обробити масиви</button>
                    <button type="submit" name="action" value="random" class="btn btn-secondary">Згенерувати випадкові</button>
                    <button type="submit" name="action" value="reset" class="btn btn-ghost">За замовчуванням</button>
                </div>
            </form>
        </section>

        <?php if (count($errors) === 0): ?>
            <section class="card" aria-labelledby="results-heading">
                <h2 id="results-heading">Результати виконання завдання (Варіант 7)</h2>

                <div class="result-block">
                    <h3>Вихідні масиви</h3>
                    <p><strong>Масив 1 (<?= count($array1) ?> ел.):</strong> <code><?= htmlspecialchars(formatArray($array1), ENT_QUOTES, 'UTF-8') ?></code></p>
                    <p><strong>Масив 2 (<?= count($array2) ?> ел.):</strong> <code><?= htmlspecialchars(formatArray($array2), ENT_QUOTES, 'UTF-8') ?></code></p>
                </div>

                <div class="result-block">
                    <h3>1. Видалення дублікатів із кожного масиву</h3>
                    <p><strong>Масив 1 без дублікатів (<?= count($unique1) ?> ел.):</strong> <code><?= htmlspecialchars(formatArray($unique1), ENT_QUOTES, 'UTF-8') ?></code></p>
                    <p><strong>Масив 2 без дублікатів (<?= count($unique2) ?> ел.):</strong> <code><?= htmlspecialchars(formatArray($unique2), ENT_QUOTES, 'UTF-8') ?></code></p>
                </div>

                <div class="result-block">
                    <h3>2. Кількість дублюючих елементів двох масивів</h3>
                    <div class="stats-grid">
                        <div class="stat-box">
                            <span class="stat-label">Дублікатів у Масиві 1</span>
                            <span class="stat-value"><?= $duplicatesIn1 ?></span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-label">Дублікатів у Масиві 2</span>
                            <span class="stat-value"><?= $duplicatesIn2 ?></span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-label">Спільних значень між масивами</span>
                            <span class="stat-value"><?= $commonCount ?></span>
                        </div>
                        <div class="stat-box stat-highlight">
                            <span class="stat-label">Усього дублюючих елементів у двох масивах</span>
                            <span class="stat-value"><?= $totalDuplicatesRemoved ?></span>
                        </div>
                    </div>
                    <p class="meta-note">
                        Спільні елементи обох масивів:
                        <code><?= $commonCount > 0 ? htmlspecialchars(formatArray($commonBetweenArrays), ENT_QUOTES, 'UTF-8') : 'відсутні' ?></code>
                    </p>
                </div>

                <div class="result-block">
                    <h3>3. Злиття двох масивів без повторюваних значень</h3>
                    <p><strong>Об&rsquo;єднаний масив без дублікатів (<?= count($mergedUnique) ?> ел.):</strong></p>
                    <p class="code-line"><code><?= htmlspecialchars(formatArray($mergedUnique), ENT_QUOTES, 'UTF-8') ?></code></p>
                </div>

                <div class="result-block">
                    <h3>4. Зміна порядку елементів (реверс через цикл <code>foreach</code>)</h3>
                    <p><strong>Реверс об&rsquo;єднаного масиву:</strong> <code><?= htmlspecialchars(formatArray($reversedMerged), ENT_QUOTES, 'UTF-8') ?></code></p>
                    <p><strong>Реверс унікального Масиву 1:</strong> <code><?= htmlspecialchars(formatArray($reversedArray1), ENT_QUOTES, 'UTF-8') ?></code></p>
                    <p><strong>Реверс унікального Масиву 2:</strong> <code><?= htmlspecialchars(formatArray($reversedArray2), ENT_QUOTES, 'UTF-8') ?></code></p>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
