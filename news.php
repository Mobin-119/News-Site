<?php
require_once __DIR__ . '/includes/init.php';

$storage = new NewsStorage(Database::connect());

// شناسه خبر از آدرس: باید عدد صحیح باشد
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$article = $id === false ? null : $storage->find($id);

if ($article === null) {
    http_response_code(404);
    $pageTitle = 'خبر پیدا نشد — پایگاه خبری دانشگاه ملی مهارت';
    require __DIR__ . '/includes/header.php';
    echo '<main class="wrap narrow"><div class="page-head"><h1>خبر پیدا نشد</h1>';
    echo '<p>خبری با این شناسه وجود ندارد یا حذف شده است.</p></div>';
    echo '<p><a href="index.php">بازگشت به صفحه اصلی</a></p></main>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $article->title . ' — پایگاه خبری دانشگاه ملی مهارت';

require __DIR__ . '/includes/header.php';
?>

<main class="wrap narrow">
    <p><a href="index.php">بازگشت به صفحه اصلی</a></p>

    <article class="card single">
        <div class="card-meta">
            <span class="tag tag-<?php echo e($article->category); ?>">
                <?php echo e($article->categoryLabel()); ?>
            </span>
            <span class="date"><?php echo jalali_date($article->createdAt); ?></span>
            <?php if ($article->important): ?>
                <span class="badge">مهم</span>
            <?php endif; ?>
        </div>

        <h1><?php echo e($article->title); ?></h1>
        <p class="article-body"><?php echo nl2br(e($article->body)); ?></p>

        <div class="card-footer">
            <?php if ($article->source !== ''): ?>
                <a class="source" href="<?php echo e($article->source); ?>"
                   target="_blank" rel="noopener">منبع خبر</a>
            <?php endif; ?>
            <span class="author"><?php echo e($article->email); ?></span>
        </div>
    </article>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
