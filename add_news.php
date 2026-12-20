<?php
require_once __DIR__ . '/includes/init.php';

if (!is_logged_in()) {
    redirect('register.php?mode=login&next=add_news.php');
}

$storage = new NewsStorage(Database::connect());
$validator = new Validator();

$title = '';
$category = '';
$body = '';
$email = $_SESSION['user']['email'] ?? '';
$source = '';
$important = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = post_text('title');
    $category = post_text('category');
    $body = post_text('body');
    $email = post_text('author_email');
    $source = post_text('source');
    $important = isset($_POST['important']);

    validate_news($validator, $title, $category, $body, $email, $source);
    $validator->check('title', !$storage->existsTitle($title), 'خبری با همین عنوان قبلاً ثبت شده است.');

    if (!$validator->hasErrors()) {
        $article = new Article($title, $category, $body, $email, $important, '', $source);
        $storage->add($article);
        redirect('index.php?saved=1');
    }
}

$pageTitle = 'ثبت خبر تازه — پایگاه خبری دانشگاه ملی مهارت';
$submitLabel = 'ذخیره خبر';

require __DIR__ . '/includes/header.php';
?>

<main class="wrap narrow">
    <div class="page-head">
        <h1>ثبت خبر تازه</h1>
        <p>فیلدهای ستاره‌دار الزامی هستند. پیش از ذخیره، همه ورودی‌ها در سرور بررسی می‌شوند.</p>
    </div>

    <?php if ($validator->hasErrors()): ?>
        <div class="alert">
            <strong>خبر ذخیره نشد.</strong>
            خطاهای زیر را برطرف کنید.
        </div>
    <?php endif; ?>

    <?php require __DIR__ . '/includes/news_form.php'; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
