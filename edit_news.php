<?php
require_once __DIR__ . '/includes/init.php';

if (!is_logged_in()) {
    redirect('register.php?mode=login');
}

$storage = new NewsStorage(Database::connect());
$validator = new Validator();

// شناسه خبر از آدرس: باید عدد صحیح باشد
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$article = $id === false ? null : $storage->find($id);

// خبر پیدا نشد: کد 404 و پیام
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

// مقدار اولیه فرم: اطلاعات فعلی خبر
$title = $article->title;
$category = $article->category;
$body = $article->body;
$email = $article->email;
$source = $article->source;
$important = $article->important;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = post_text('title');
    $category = post_text('category');
    $body = post_text('body');
    $email = post_text('author_email');
    $source = post_text('source');
    $important = isset($_POST['important']);

    validate_news($validator, $title, $category, $body, $email, $source);
    $validator->check(
        'title',
        !$storage->existsTitle($title, $article->id),
        'خبر دیگری با همین عنوان قبلاً ثبت شده است.'
    );

    if (!$validator->hasErrors()) {
        $article->title = $title;
        $article->category = $category;
        $article->body = $body;
        $article->email = $email;
        $article->source = $source;
        $article->important = $important;

        $storage->update($article);
        redirect('index.php?updated=1');
    }
}

$pageTitle = 'ویرایش خبر — پایگاه خبری دانشگاه ملی مهارت';
$submitLabel = 'ذخیره تغییرات';

require __DIR__ . '/includes/header.php';
?>

<main class="wrap narrow">
    <div class="page-head">
        <h1>ویرایش خبر</h1>
        <p>تغییرها را بنویسید و ذخیره کنید. همه ورودی‌ها در سرور بررسی می‌شوند.</p>
    </div>

    <?php if ($validator->hasErrors()): ?>
        <div class="alert">
            <strong>تغییرات ذخیره نشد.</strong>
            خطاهای زیر را برطرف کنید.
        </div>
    <?php endif; ?>

    <?php require __DIR__ . '/includes/news_form.php'; ?>

    <p><a href="index.php">بازگشت به صفحه اصلی</a></p>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
