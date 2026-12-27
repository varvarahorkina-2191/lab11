<?php
date_default_timezone_set('Europe/Moscow');

// Пустая строка означает, что пользователь ещё не выбирал тип вёрстки.
$type = $_GET['html_type'] ?? '';
if ($type !== 'TABLE' && $type !== 'DIV') {
    $type = '';
}

$content = $_GET['content'] ?? '';
if (!in_array($content, ['2','3','4','5','6','7','8','9'], true)) {
    $content = '';
}

// В каждом меню сохраняем выбор из другого меню.
$keepNumber = '';
if ($content !== '') {
    $keepNumber = '&amp;content=' . $content;
}
$keepType = '';
if ($type !== '') {
    $keepType = 'html_type=' . $type . '&amp;';
}

$first = 2;
$last = 9;
$title = 'Полная таблица умножения';
if ($content !== '') {
    $first = $last = (int) $content;
    $title = 'Таблица умножения на ' . $content;
}

// В самих примерах ссылки передают только число, без html_type.
function outNumAsLink($number) {
    if ($number <= 9) {
        return '<a href="?content=' . $number . '">' . $number . '</a>';
    }
    return $number;
}

function exampleText($n, $i) {
    return outNumAsLink($n) . ' × ' . outNumAsLink($i)
        . ' = <strong>' . outNumAsLink($n * $i) . '</strong>';
}

// В таблице каждый пример находится в отдельной ячейке.
function outTableForm($first, $last) {
    echo '<table><tbody>';
    for ($i = 2; $i <= 9; $i++) {
        echo '<tr>';
        for ($n = $first; $n <= $last; $n++) {
            echo '<td>' . exampleText($n, $i) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
}

// В блочной вёрстке для каждого числа создаём отдельную карточку.
function outDivForm($first, $last) {
    echo '<div class="cards">';
    for ($n = $first; $n <= $last; $n++) {
        echo '<div class="card">';
        echo '<h2>Умножение на ' . outNumAsLink($n) . '</h2>';
        for ($i = 2; $i <= 9; $i++) {
            echo '<p>' . exampleText($n, $i) . '</p>';
        }
        echo '</div>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> — Лабораторная № 11</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: auto; max-width: 1220px; padding: 0 4%; background: #edf7ff; color: #302737; font: 16px Arial, sans-serif; }
        header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; padding: 22px 0; }
        header { border-bottom: 1px solid #b3d4ec; }
        header strong, h1 { color: #721832; }
        header strong { font-size: 18px; }
        h1 { font-size: 28px; margin: 32px 0 24px; }
        nav { display: flex; gap: 6px; }
        nav a { display: block; padding: 11px; background: #d1eaff; color: #61142c; text-align: center; border-radius: 6px; }
        a { text-decoration: none; color: inherit; }
        header nav a:not(.selected):hover { background: #b6dcfa; }
        nav .selected { background: #721832; color: white; }
        main { display: flex; gap: 18px; align-items: flex-start; }
        main nav { flex-direction: column; }
        section { flex: 1; min-width: 0; overflow-x: auto; text-align: center; }
        section strong { color: #721832; }

        table { width: 100%; border-collapse: collapse; background: white; }
        td { border: 1px solid #a2c9e4; padding: 14px 8px; white-space: nowrap; }
        tr:nth-child(even) { background: #deefff; }

        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .card { background: white; border: 1px solid #badbf4; border-radius: 12px; overflow: hidden; padding-bottom: 10px; }
        h2 { margin: 0 0 10px; padding: 12px 0; background: #c3e4ff; color: #721832; font-size: 17px; }
        .card p { margin: 0; line-height: 1.7; }
        .single table, .single .cards { max-width: 360px; margin: auto; font-size: 26px; grid-template-columns: 1fr; }
        .single h2 { font-size: 20px; }
        .single td { padding: 8px; }
        footer { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 18px 0; line-height: 1.6; border-top: 1px solid #b3d4ec; margin-top: 32px; color: #644451; font-size: 14px; }
        .author { margin-left: auto; text-align: right; }
        @media (max-width: 900px) { .cards { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 550px) {
            .cards { grid-template-columns: 1fr; }
            main { gap: 8px; }
            header nav a { font-size: 14px; padding: 9px; }
        }
    </style>
</head>
<body>
<header>
    <strong>Лабораторная № 11</strong>
    <nav aria-label="Тип вёрстки">
        <a href="?html_type=TABLE<?= $keepNumber ?>" class="<?= $type === 'TABLE' ? 'selected' : '' ?>">Табличная верстка</a>
        <a href="?html_type=DIV<?= $keepNumber ?>" class="<?= $type === 'DIV' ? 'selected' : '' ?>">Блочная верстка</a>
    </nav>
</header>
<h1><?= $title ?></h1>
<main>
    <nav aria-label="Выбор таблицы">
        <a href="<?= $type === '' ? 'index.php' : '?html_type=' . $type ?>" class="<?= $content === '' ? 'selected' : '' ?>">Всё</a>
        <?php for ($i = 2; $i <= 9; $i++): ?>
            <a href="?<?= $keepType ?>content=<?= $i ?>" class="<?= $content === (string) $i ? 'selected' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </nav>
    <section class="<?= $content === '' ? '' : 'single' ?>" aria-label="Примеры">
        <?php
        if ($type === 'DIV') {
            outDivForm($first, $last);
        } else {
            outTableForm($first, $last);
        }
        ?>
    </section>
</main>
<footer>
    <div>
        <?= $type === 'DIV' ? 'Блочная вёрстка' : 'Табличная вёрстка' ?> · <?= $title ?>
    </div>
    <div class="author">
        <?= date('d.m.Y H:i:s') ?> МСК<br>
        Хоркина Варвара, 251-361
    </div>
</footer>
</body>
</html>
