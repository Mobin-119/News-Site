<?php
require_once __DIR__ . '/includes/init.php';

if (empty($_SESSION['user'])) {
    redirect('register.php?mode=login&next=add_news.php');
}

$storage = new NewsStorage(__DIR__ . '/data/news.json');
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

    $validator->required('title', $title, 'عنوان خبر را بنویسید.');
    $validator->length('title', $title, 5, 100, 'عنوان خبر باید بین ۵ تا ۱۰۰ حرف باشد.');
    $validator->inList('category', $category, array_keys(get_categories()), 'دسته‌بندی خبر را انتخاب کنید.');
    $validator->length('body', $body, 20, 2000, 'متن خبر باید بین ۲۰ تا ۲۰۰۰ حرف باشد.');
    $validator->email('author_email', $email, 'ایمیل معتبر نیست.');
    $validator->url('source', $source, 'آدرس منبع خبر درست نیست. نمونه: https://example.com/news');
    $validator->check('title', !$storage->existsTitle($title), 'خبری با همین عنوان قبلاً ثبت شده است.');

    if (!$validator->hasErrors()) {
        $storage->add(new Article($title, $category, $body, $email, $important, '', $source));
        redirect('index.php?saved=1');
    }
}

$pageTitle = 'ثبت خبر تازه — پایگاه خبری دانشگاه ملی مهارت';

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

    <form method="post" class="card form-card" novalidate>
        <div class="field">
            <label for="title">عنوان خبر *</label>
            <input type="text" id="title" name="title"
                   value="<?php echo e($title); ?>">
            <?php show_error($validator->error('title')); ?>
        </div>

        <div class="field">
            <label for="category">دسته‌بندی *</label>
            <select id="category" name="category">
                <option value="">-- انتخاب کنید --</option>
                <?php foreach (get_categories() as $key => $label): ?>
                    <option value="<?php echo e($key); ?>"
                        <?php if ($category === $key) { echo 'selected'; } ?>>
                        <?php echo e($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php show_error($validator->error('category')); ?>
        </div>

        <div class="field">
            <label for="body">متن خبر *</label>
            <textarea id="body" name="body" rows="7"><?php echo e($body); ?></textarea>
            <?php show_error($validator->error('body')); ?>
        </div>

        <div class="field">
            <label for="author_email">ایمیل نویسنده *</label>
            <input type="email" id="author_email" name="author_email"
                   dir="ltr" value="<?php echo e($email); ?>">
            <?php show_error($validator->error('author_email')); ?>
        </div>

        <div class="field">
            <label for="source">آدرس منبع خبر <span class="hint">(اختیاری)</span></label>
            <input type="text" id="source" name="source"
                   dir="ltr" placeholder="https://example.com/news"
                   value="<?php echo e($source); ?>">
            <?php show_error($validator->error('source')); ?>
        </div>

        <div class="field">
            <label class="check">
                <input type="checkbox" name="important" value="1"
                    <?php if ($important) { echo 'checked'; } ?>>
                این خبر مهم است و بالای صفحه برچسب «مهم» بگیرد
            </label>
        </div>

        <button type="submit">ذخیره خبر</button>
    </form>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
