<?php
require __DIR__ . '/upload.php';

$books = [];
foreach (scandir($folder) as $name) {
    if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) === 'txt' && is_file($folder . '/' . $name)) {
        $books[] = $name;
    }
}

if (isset($_GET['open'])) {
    $book = $_GET['open'];
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');

    if (in_array($book, $books, true)) {
        readfile($folder . '/' . $book);
    } else {
        http_response_code(404);
        echo 'Файл не знайдено.';
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ІДЗ №2 - Бібліотека</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Електронна бібліотека</h1>
        <form method="post" enctype="multipart/form-data">
            <label for="book">Текстовий файл (.txt, UTF-8, до 1 МБ)</label>
            <input type="file" id="book" name="book" accept=".txt" required>
            <button type="submit">Завантажити</button>
        </form>

        <p role="status"><?= $message ?></p>

        <h2>Список файлів</h2>
        <?php if (empty($books)): ?>
            <p>У бібліотеці ще немає файлів.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($books as $name): ?>
                    <li>
                        <a href="?open=<?= rawurlencode($name) ?>" target="_blank" rel="noopener">
                            <?= htmlspecialchars($name) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</body>
</html>
