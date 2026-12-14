<?php
session_start();

$categories = [
    'campus'  => 'دانشگاهی',
    'science' => 'علمی',
    'events'  => 'رویدادها',
    'sports'  => 'ورزشی',
];

$all = [];
$file = __DIR__ . '/data/news.json';
if (is_file($file)) {
    $all = json_decode(file_get_contents($file), true);
    if (!is_array($all)) {
        $all = [];
    }
}

$all = array_reverse($all);

$q = '';
if (isset($_GET['q']) && is_string($_GET['q'])) {
    $q = trim($_GET['q']);
}

$cat = '';
if (isset($_GET['cat']) && is_string($_GET['cat']) && array_key_exists($_GET['cat'], $categories)) {
    $cat = $_GET['cat'];
}

$saved = isset($_GET['saved']);

function fa_number($number)
{
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    return str_replace($en, $fa, (string) $number);
}

function g2j($gy, $gm, $gd)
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

function jalali_date($datetime)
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

$visible = [];
foreach ($all as $item) {
    if ($cat !== '' && ($item['category'] ?? '') !== $cat) {
        continue;
    }
    if ($q !== '' && mb_stripos($item['title'] ?? '', $q) === false) {
        continue;
    }
    $visible[] = $item;
}

$count = count($visible);

$perCategory = [];
foreach ($all as $item) {
    $key = $item['category'] ?? '';
    $perCategory[$key] = ($perCategory[$key] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>پایگاه خبری دانشگاه ملی مهارت</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php $active = 'home'; require __DIR__ . '/header.php'; ?>

<main class="wrap">
    <section class="hero">
        <div class="hero-text">
            <h1>تازه‌ترین اخبار</h1>
            <p>خبرهای دانشگاه را بخوانید، جستجو کنید و خبر تازه بنویسید.</p>
        </div>
        <form method="get" class="search">
            <input type="text" name="q" placeholder="عنوان خبر را جستجو کنید…"
                   value="<?php echo htmlspecialchars($q); ?>">
            <?php if ($cat !== ''): ?>
                <input type="hidden" name="cat" value="<?php echo htmlspecialchars($cat); ?>">
            <?php endif; ?>
            <button type="submit">جستجو</button>
        </form>
    </section>

    <?php if ($saved): ?>
        <div class="success">خبر شما با موفقیت ثبت شد.</div>
    <?php endif; ?>

    <div class="chips">
        <a href="index.php" class="chip<?php echo $cat === '' ? ' is-active' : ''; ?>">
            همه <span><?php echo fa_number(count($all)); ?></span>
        </a>
        <?php foreach ($categories as $key => $label): ?>
            <a href="index.php?cat=<?php echo $key; ?>"
               class="chip<?php echo $cat === $key ? ' is-active' : ''; ?>">
                <?php echo $label; ?>
                <span><?php echo fa_number($perCategory[$key] ?? 0); ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <p class="result-count">
        <?php echo fa_number($count); ?> خبر پیدا شد
        <?php if ($cat !== ''): ?>
            در دسته «<?php echo $categories[$cat]; ?>»
        <?php endif; ?>
    </p>

    <section class="news-list">
        <?php foreach ($visible as $item): ?>
            <article class="card">
                <div class="card-meta">
                    <span class="tag tag-<?php echo htmlspecialchars($item['category'] ?? ''); ?>">
                        <?php echo $categories[$item['category'] ?? ''] ?? 'بدون دسته'; ?>
                    </span>
                    <span class="date"><?php echo jalali_date($item['created_at'] ?? ''); ?></span>
                    <?php if (!empty($item['important'])): ?>
                        <span class="badge">مهم</span>
                    <?php endif; ?>
                </div>

                <h2><?php echo htmlspecialchars($item['title'] ?? ''); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($item['body'] ?? '')); ?></p>

                <div class="card-footer">
                    <?php if (!empty($item['source'])): ?>
                        <a class="source" href="<?php echo htmlspecialchars($item['source']); ?>"
                           target="_blank" rel="noopener">منبع خبر</a>
                    <?php endif; ?>
                    <span class="author"><?php echo htmlspecialchars($item['email'] ?? ''); ?></span>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if ($count === 0): ?>
        <div class="empty">
            <strong>خبری پیدا نشد.</strong>
            <span>عبارت جستجو را کوتاه‌تر کنید یا دسته‌بندی دیگری را انتخاب کنید.</span>
        </div>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <div class="wrap">پایگاه خبری دانشگاه ملی مهارت — نسخه آزمایشی درس برنامه‌نویسی وب</div>
</footer>
</body>
</html>
