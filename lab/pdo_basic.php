<?php
echo '<meta charset="UTF-8"><pre>';

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=news_site;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $rows = $pdo->query('SELECT id, title FROM news')->fetchAll();
    print_r($rows);
} catch (PDOException $ex) {
    echo 'خطا: ' . $ex->getMessage();
}

echo '</pre>';
