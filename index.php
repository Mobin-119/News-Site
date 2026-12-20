<?php
require_once __DIR__ . '/includes/init.php';

$storage = new NewsStorage(Database::connect());
$categories = get_categories();

// عبارت جستجو (از آدرس): اگر نبود یا متن نبود، خالی در نظر بگیر
$q = '';
if (isset($_GET['q']) && is_string($_GET['q'])) {
    $q = trim($_GET['q']);
}

// فیلتر دسته‌بندی (فقط از دسته‌های مجاز)
$cat = '';
if (isset($_GET['cat']) && is_string($_GET['cat']) && array_key_exists($_GET['cat'], $categories)) {
    $cat = $_GET['cat'];
}

// شماره صفحه (تمرین ۵: صفحه‌بندی، ۵ خبر در هر صفحه)
$perPage = 5;
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
if ($page === false || $page < 1) {
    $page = 1;
}

$total = $storage->countFiltered($q, $cat);
$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}

$articles = $storage->searchFiltered($q, $cat, $perPage, ($page - 1) * $perPage);
$perCategory = $storage->countByCategory();

// پارامترهای ثابت آدرس برای لینک صفحه‌بندی
$query = [];
if ($q !== '') {
    $query['q'] = $q;
}
if ($cat !== '') {
    $query['cat'] = $cat;
}

function page_url(int $page, array $query): string
{
    $query['page'] = $page;

    return 'index.php?' . http_build_query($query);
}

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

    <?php if (isset($_GET['saved'])): ?>
        <div class="success">خبر شما با موفقیت ثبت شد.</div>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
        <div class="success">تغییرات خبر ذخیره شد.</div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <div class="success">خبر حذف شد.</div>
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
        <?php echo fa_number($total); ?> خبر پیدا شد
        <?php if ($cat !== ''): ?>
            در دسته «<?php echo e($categories[$cat]); ?>»
        <?php endif; ?>
        <?php if ($totalPages > 1): ?>
            — صفحه <?php echo fa_number($page); ?> از <?php echo fa_number($totalPages); ?>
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

                <h2>
                    <a href="news.php?id=<?php echo (int) $article->id; ?>">
                        <?php echo e($article->title); ?>
                    </a>
                </h2>
                <p><?php echo nl2br(e($article->shortBody())); ?></p>

                <div class="card-footer">
                    <?php if ($article->source !== ''): ?>
                        <a class="source" href="<?php echo e($article->source); ?>"
                           target="_blank" rel="noopener">منبع خبر</a>
                    <?php endif; ?>
                    <span class="author"><?php echo e($article->email); ?></span>
                </div>

                <?php if (is_logged_in()): ?>
                    <div class="actions">
                        <a href="edit_news.php?id=<?php echo (int) $article->id; ?>">ویرایش</a>
                        <form method="post" action="delete_news.php"
                              onsubmit="return confirm('این خبر حذف شود؟');">
                            <input type="hidden" name="id" value="<?php echo (int) $article->id; ?>">
                            <button type="submit" class="link-btn">حذف</button>
                        </form>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>

    <?php if ($total === 0): ?>
        <div class="empty">
            <strong>خبری پیدا نشد.</strong>
            <span>عبارت جستجو را کوتاه‌تر کنید یا دسته‌بندی دیگری را انتخاب کنید.</span>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php if ($page > 1): ?>
                <a href="<?php echo e(page_url($page - 1, $query)); ?>">قبلی</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="is-active"><?php echo fa_number($i); ?></span>
                <?php else: ?>
                    <a href="<?php echo e(page_url($i, $query)); ?>"><?php echo fa_number($i); ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="<?php echo e(page_url($page + 1, $query)); ?>">بعدی</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
