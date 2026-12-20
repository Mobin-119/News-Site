<?php
require_once __DIR__ . '/includes/init.php';

// حذف فقط با POST انجام می‌شود (نه با کلیک روی یک لینک ساده)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

if (!is_logged_in()) {
    redirect('register.php?mode=login');
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
if ($id !== false) {
    $storage = new NewsStorage(Database::connect());
    $storage->delete($id);
}

redirect('index.php?deleted=1');
