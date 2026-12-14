<?php
$user   = $_SESSION['user'] ?? null;
$active = $active ?? 'home';
?>
<header class="site-header">
    <div class="wrap header-inner">
        <a href="index.php" class="brand">
            <span class="brand-mark">خ</span>
            <span class="brand-text">
                <strong>پایگاه خبری دانشگاه ملی مهارت</strong>
                <small>اخبار صنعتی، علمی و فرهنگی</small>
            </span>
        </a>
        <nav class="main-nav">
            <a href="add_news.php"<?php if ($active === 'add') { echo ' class="active"'; } ?>>ثبت خبر</a>
            <?php if ($user): ?>
                <a href="logout.php" class="logout">خروج</a>
            <?php else: ?>
                <a href="register.php"<?php if ($active === 'auth') { echo ' class="active"'; } ?>>ورود / ثبت‌نام</a>
            <?php endif; ?>
            <a href="index.php"<?php if ($active === 'home') { echo ' class="active"'; } ?>>صفحه اصلی</a>
        </nav>
    </div>
</header>
