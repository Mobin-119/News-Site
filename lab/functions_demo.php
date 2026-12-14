<?php
require_once __DIR__ . '/../includes/functions.php';

echo '<meta charset="UTF-8"><pre>';

function say_hello(): void
{
    echo "سلام!\n";
}

function is_even(int $n): bool
{
    return $n % 2 === 0;
}

function average(array $numbers): float
{
    if (count($numbers) === 0) {
        return 0;
    }

    return array_sum($numbers) / count($numbers);
}

function full_name(string $first, string $last): string
{
    return trim($first . ' ' . $last);
}

function welcome(string $name, string $greeting = 'سلام'): string
{
    return $greeting . ' ' . $name;
}

say_hello();
say_hello();

echo welcome('علی') . "\n";
echo welcome('علی', 'درود') . "\n";

echo 'زوج است؟ ' . (is_even(8) ? 'بله' : 'نه') . "\n";
echo 'میانگین: ' . average([10, 15, 20]) . "\n";
echo 'نام کامل: ' . full_name('مبین', 'همت') . "\n";
echo 'تاریخ: ' . jalali_date('2026-12-14 16:00') . "\n";

echo '</pre>';
