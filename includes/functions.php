<?php

function e($text): string
{
    return htmlspecialchars((string) $text);
}

function post_text(string $key, bool $trim = true): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }

    return $trim ? trim($value) : $value;
}

function post_list(string $key): array
{
    $value = $_POST[$key] ?? [];
    if (!is_array($value)) {
        return [];
    }

    return array_values(array_filter($value, 'is_string'));
}

function get_categories(): array
{
    return [
        'campus'  => 'دانشگاهی',
        'science' => 'علمی',
        'events'  => 'رویدادها',
        'sports'  => 'ورزشی',
    ];
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// قاعده‌های مشترک اعتبارسنجی خبر (ثبت و ویرایش)
function validate_news(
    Validator $v,
    string $title,
    string $category,
    string $body,
    string $email,
    string $source = ''
): void {
    $v->required('title', $title, 'عنوان خبر را بنویسید.');
    $v->length('title', $title, 5, 100, 'عنوان خبر باید بین ۵ تا ۱۰۰ حرف باشد.');
    $v->inList('category', $category, array_keys(get_categories()), 'دسته‌بندی خبر را انتخاب کنید.');
    $v->length('body', $body, 20, 2000, 'متن خبر باید بین ۲۰ تا ۲۰۰۰ حرف باشد.');
    $v->email('author_email', $email, 'ایمیل معتبر نیست.');
    $v->url('source', $source, 'آدرس منبع خبر درست نیست. نمونه: https://example.com/news');
}

// آیا کاربر وارد شده است؟
function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

function show_error(string $message): void
{
    if ($message !== '') {
        echo '<span class="error">' . e($message) . '</span>';
    }
}

function fa_number($number): string
{
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    return str_replace($en, $fa, (string) $number);
}

function g2j(int $gy, int $gm, int $gd): array
{
    $g_days = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $jy = $gy <= 1600 ? 0 : 979;
    $gy -= $gy <= 1600 ? 621 : 1600;
    $gy2 = $gm > 2 ? $gy + 1 : $gy;
    $days = 365 * $gy
        + intdiv($gy2 + 3, 4)
        - intdiv($gy2 + 99, 100)
        + intdiv($gy2 + 399, 400)
        - 80 + $gd + $g_days[$gm - 1];

    $jy += 33 * intdiv($days, 12053);
    $days %= 12053;
    $jy += 4 * intdiv($days, 1461);
    $days %= 1461;
    if ($days > 365) {
        $jy += intdiv($days - 1, 365);
        $days = ($days - 1) % 365;
    }
    $jm = $days < 186 ? 1 + intdiv($days, 31) : 7 + intdiv($days - 186, 30);
    $jd = 1 + ($days < 186 ? $days % 31 : ($days - 186) % 30);

    return [$jy, $jm, $jd];
}

function jalali_date(string $datetime): string
{
    $time = strtotime($datetime);
    if ($time === false) {
        return $datetime;
    }

    [$jy, $jm, $jd] = g2j((int) date('Y', $time), (int) date('n', $time), (int) date('j', $time));
    $months = [
        1 => 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
        'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند',
    ];

    return fa_number($jd) . ' ' . $months[$jm] . ' ' . fa_number($jy)
        . ' ساعت ' . fa_number(date('H:i', $time));
}
