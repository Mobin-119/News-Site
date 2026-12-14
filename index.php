<?php
require_once __DIR__ . '/includes/init.php';

$storage = new NewsStorage(__DIR__ . '/data/news.json');
$categories = get_categories();

$q = '';
if (isset($_GET['q']) && is_string($_GET['q'])) {
    $q = trim($_GET['q']);
}

$cat = '';
if (isset($_GET['cat']) && is_string($_GET['cat']) && array_key_exists($_GET['cat'], $categories)) {
    $cat = $_GET['cat'];
}

$all = $storage->all();
$articles = $cat !== '' ? $storage->searchByCategory($cat) : $all;

if ($q !== '') {
    $found = [];
    foreach ($articles as $article) {
        if (mb_stripos($article->title, $q) !== false) {
            $found[] = $article;
        }
    }
    $articles = $found;
}

$count = count($articles);

$perCategory = [];
foreach ($all as $article) {
    $perCategory[$article->category] = ($perCategory[$article->category] ?? 0) + 1;
}

$saved = isset($_GET['saved']);
$pageTitle = 'تازه‌ترین اخبار — پایگاه خبری دانشگاه ملی مهارت';

require __DIR__ . '/includes/header.php';
?>

<main class="wrap">
    <section class="hero">
        <div class="hero-text">
            <h1>تازه‌ترین اخبار</h1>
            <p>خبرهای دانشگاه را بخوانید، جستجو کنید و خبر تازه بنویسید.</p>
        </div>
        <form method="get" class="search">
            <input type="text" name="q" placeholder="عنوان خبر را جستجو کنید…"
                   value="<?php echo e($q); ?>">
            <?php if ($cat !== ''): ?>
                <input type="hidden" name="cat" value="<?php echo e($cat); ?>">
            <?php endif; ?>
            <button type="submit">جستجو</button>
        </form>
    </section>

    <?php if ($saved): ?>
        <div class="success">خبر شما با موفقیت ثبت شد.</div>
    <?php endif; ?>

    <div class="chips">
        <a href="index.php" class="chip<?php echo $cat === '' ? ' is-active' : ''; ?>">
            همه <span><?php echo fa_number($storage->count()); ?></span>
        </a>
        <?php foreach ($categories as $key => $label): ?>
            <a href="index.php?cat=<?php echo e($key); ?>"
               class="chip<?php echo $cat === $key ? ' is-active' : ''; ?>">
                <?php echo e($label); ?>
                <span><?php echo fa_number($perCategory[$key] ?? 0); ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <p class="result-count">
        <?php echo fa_number($count); ?> خبر پیدا شد
        <?php if ($cat !== ''): ?>
            در دسته «<?php echo e($categories[$cat]); ?>»
        <?php endif; ?>
    </p>

    <section class="news-list">
        <?php foreach ($articles as $article): ?>
            <article class="card">
                <div class="card-meta">
                    <span class="tag tag-<?php echo e($article->category); ?>">
                        <?php echo e($article->categoryLabel()); ?>
                    </span>
                    <span class="date"><?php echo jalali_date($article->createdAt); ?></span>
                    <?php if ($article->important): ?>
                        <span class="badge">مهم</span>
                    <?php endif; ?>
                </div>

                <h2><?php echo e($article->title); ?></h2>
                <p><?php echo nl2br(e($article->shortBody())); ?></p>

                <div class="card-footer">
                    <?php if ($article->source !== ''): ?>
                        <a class="source" href="<?php echo e($article->source); ?>"
                           target="_blank" rel="noopener">منبع خبر</a>
                    <?php endif; ?>
                    <span class="author"><?php echo e($article->email); ?></span>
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

<?php require __DIR__ . '/includes/footer.php'; ?>
