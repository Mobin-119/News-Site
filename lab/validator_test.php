<?php
require_once __DIR__ . '/../includes/init.php';

echo '<meta charset="UTF-8"><pre>';

$v = new Validator();
$v->required('title', '', 'عنوان لازم است');
$v->length('title', '', 5, 100, 'عنوان کوتاه است');
$v->email('email', 'ali@', 'ایمیل نامعتبر');
$v->email('email2', 'ali@example.com', 'این نباید دیده شود');
$v->url('source', 'example com', 'آدرس منبع نامعتبر');
$v->url('source2', '', 'این نباید دیده شود');
$v->inList('category', 'unknown', array_keys(get_categories()), 'دسته نامعتبر');
$v->check('agree', false, 'قوانین پذیرفته نشده');

echo 'hasErrors: ' . ($v->hasErrors() ? 'yes' : 'no') . "\n";
echo 'title: ' . $v->error('title') . "\n";
echo 'email: ' . $v->error('email') . "\n";
echo 'email2: [' . $v->error('email2') . "]\n";
echo 'source: ' . $v->error('source') . "\n";
echo 'category: ' . $v->error('category') . "\n";

echo '</pre>';
