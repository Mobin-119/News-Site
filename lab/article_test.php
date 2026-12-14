<?php
require_once __DIR__ . '/../includes/init.php';

echo '<meta charset="UTF-8"><pre>';

$a = new Article('عنوان آزمایشی', 'science', str_repeat('متن خبر ', 30), 'a@b.com', true);
echo $a->title . "\n";
echo $a->categoryLabel() . "\n";
echo mb_strlen($a->shortBody()) . " نویسه در خلاصه\n";
print_r($a->toArray());

$data = [
    'title'      => 'ساخته‌شده از آرایه',
    'category'   => 'unknown',
    'body'       => 'متن',
    'email'      => 'c@d.com',
    'important'  => false,
    'created_at' => '2026-01-01 10:00',
];

$b = Article::fromArray($data);
echo $b->title . ' | ' . $b->categoryLabel() . "\n";

$storage = new NewsStorage(__DIR__ . '/../data/news.json');
echo 'تعداد کل اخبار: ' . $storage->count() . "\n";
echo 'جستجوی «فوتسال»: ' . count($storage->search('فوتسال')) . "\n";
echo 'دسته علمی: ' . count($storage->searchByCategory('science')) . "\n";

echo '</pre>';
