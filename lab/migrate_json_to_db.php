<?php
// انتقال خبر‌ها و کاربران قدیمی از داده‌های json و data به بانک اطلاعاتی.
// فقط یک بار اجرا کنید؛ اجرای دوباره خبر‌ها را تکراری می‌کند.
require_once __DIR__ . '/../includes/init.php';

echo '<meta charset="UTF-8"><pre>';

$pdo = Database::connect();
$storage = new NewsStorage($pdo);

// ---------- انتقال خبر‌ها ----------
$rows = json_decode(file_get_contents(__DIR__ . '/../data/news.json'), true);
if (!is_array($rows)) {
    $rows = [];
}

$count = 0;
foreach ($rows as $row) {
    if (!is_array($row)) {
        continue;
    }
    $storage->add(Article::fromArray($row));
    $count++;
}
echo $count . " خبر منتقل شد.\n";

// ---------- انتقال کاربران ----------
$usersFile = __DIR__ . '/../data/users.json';
$userCount = 0;

if (is_file($usersFile)) {
    $users = json_decode((string) file_get_contents($usersFile), true);
    if (!is_array($users)) {
        $users = [];
    }

    $sql = 'INSERT IGNORE INTO users '
        . '(name, email, password_hash, gender, interests, created_at) '
        . 'VALUES (:name, :email, :hash, :gender, :interests, :created_at)';
    $stmt = $pdo->prepare($sql);

    foreach ($users as $user) {
        if (!is_array($user) || empty($user['email'])) {
            continue;
        }
        $interests = $user['interests'] ?? [];
        if (is_array($interests)) {
            $interests = implode(',', $interests);
        }
        $created = $user['created_at'] ?? '';
        $time = strtotime((string) $created);

        $stmt->execute([
            'name'       => $user['name'] ?? '',
            'email'      => $user['email'],
            'hash'       => $user['password'] ?? '',
            'gender'     => $user['gender'] ?? '',
            'interests'  => (string) $interests,
            'created_at' => $time === false ? date('Y-m-d H:i:s') : date('Y-m-d H:i:s', $time),
        ]);
        $userCount++;
    }
}
echo $userCount . " کاربر منتقل شد.\n";

echo '</pre>';
