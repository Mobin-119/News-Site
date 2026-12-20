<?php
require_once __DIR__ . '/../includes/init.php';

echo '<meta charset="UTF-8"><pre>';

$a = new Article('عنوان آزمایشی', 'science', str_repeat('متن خبر ', 30), 'a@b.com', true, '', 'https://example.com', 5);
echo $a->title . " | id: " . $a->id . "\n";
echo $a->categoryLabel() . "\n";
echo mb_strlen($a->shortBody()) . " نویسه در خلاصه\n";
print_r($a->toArray());

$data = [
    'id'         => 7,
    'title'      => 'ساخته‌شده از آرایه',
    'category'   => 'unknown',
    'body'       => 'متن',
    'email'      => 'c@d.com',
    'important'  => false,
    'created_at' => '2026-01-01 10:00:00',
];

$b = Article::fromArray($data);
echo $b->title . ' | ' . $b->categoryLabel() . ' | id: ' . $b->id . "\n";

$storage = new NewsStorage(Database::connect());
echo 'تعداد کل اخبار: ' . $storage->count() . "\n";
echo 'جستجوی «فوتسال»: ' . count($storage->search('فوتسال')) . "\n";
echo 'دسته علمی: ' . count($storage->byCategory('science')) . "\n";
echo 'دسته‌ها و تعداد: ' . json_encode($storage->countByCategory(), JSON_UNESCAPED_UNICODE) . "\n";

echo '</pre>';
