<?php
$folder = __DIR__ . '/files';
$message = '';

if (!is_dir($folder)) {
    mkdir($folder);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['book'] ?? null;

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $message = 'Не вдалося завантажити файл. Виберіть файл до 1 МБ.';
    } else {
        $name = $file['name'];
        $path = $folder . '/' . $name;

        if (!preg_match("/^[\p{L}\p{N} _()'’-]+\.txt$/iuD", $name)) {
            $message = 'Виберіть файл .txt з простою назвою, наприклад Кобзар.txt.';
        } elseif ($file['size'] > 1024 * 1024) {
            $message = 'Розмір файлу перевищує 1 МБ.';
        } elseif (file_exists($path)) {
            $message = 'Файл з такою назвою вже є. Перейменуйте новий файл.';
        } else {
            $text = file_get_contents($file['tmp_name']);

            if (!preg_match('//u', $text) || str_contains($text, "\0")) {
                $message = 'Збережіть текст у кодуванні UTF-8.';
            } elseif (move_uploaded_file($file['tmp_name'], $path)) {
                header('Location: index.php?uploaded=1', true, 303);
                exit;
            } else {
                $message = 'Не вдалося зберегти файл.';
            }
        }
    }
} elseif (isset($_GET['uploaded'])) {
    $message = 'Файл додано до бібліотеки.';
}
