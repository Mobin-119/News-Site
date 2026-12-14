<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: register.php?mode=login&next=add_news.php');
    exit;
}

$categories = [
    'campus'  => 'دانشگاهی',
    'science' => 'علمی',
    'events'  => 'رویدادها',
    'sports'  => 'ورزشی',
];

$errors = [];

$title     = '';
$category  = '';
$body      = '';
$email     = $_SESSION['user']['email'] ?? '';
$source    = '';
$important = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = trim($_POST['title'] ?? '');
    $category  = $_POST['category'] ?? '';
    $body      = trim($_POST['body'] ?? '');
    $email     = trim($_POST['author_email'] ?? '');
    $source    = trim($_POST['source'] ?? '');
    $important = isset($_POST['important']);

    if ($title === '') {
        $errors['title'] = 'عنوان خبر را بنویسید.';
    } elseif (mb_strlen($title) < 5) {
        $errors['title'] = 'عنوان خبر باید حداقل ۵ حرف باشد.';
    } elseif (mb_strlen($title) > 100) {
        $errors['title'] = 'عنوان خبر باید حداکثر ۱۰۰ حرف باشد.';
    }

    if (!array_key_exists($category, $categories)) {
        $errors['category'] = 'دسته‌بندی خبر را انتخاب کنید.';
    }

    if (mb_strlen($body) < 20) {
        $errors['body'] = 'متن خبر باید حداقل ۲۰ حرف باشد.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['author_email'] = 'ایمیل معتبر نیست.';
    }

    if ($source !== '' && !filter_var($source, FILTER_VALIDATE_URL)) {
        $errors['source'] = 'آدرس منبع خبر درست نیست. نمونه: https://example.com/news';
    }

    $file = __DIR__ . '/data/news.json';
    if (!isset($errors['title']) && is_file($file)) {
        $all = json_decode(file_get_contents($file), true);
        if (is_array($all)) {
            foreach ($all as $item) {
                if (mb_strtolower(trim($item['title'] ?? '')) === mb_strtolower($title)) {
                    $errors['title'] = 'خبری با همین عنوان قبلاً ثبت شده است.';
                    break;
                }
            }
        }
    }

    if (count($errors) === 0) {
        $all = json_decode(file_get_contents($file), true);
        if (!is_array($all)) {
            $all = [];
        }

        $all[] = [
            'title'      => $title,
            'category'   => $category,
            'body'       => $body,
            'email'      => $email,
            'source'     => $source,
            'important'  => $important,
            'created_at' => date('Y-m-d H:i'),
        ];

        $json = json_encode($all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        file_put_contents($file, $json);

        header('Location: index.php?saved=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ثبت خبر تازه</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php $active = 'add'; require __DIR__ . '/header.php'; ?>

<main class="wrap narrow">
    <div class="page-head">
        <h1>ثبت خبر تازه</h1>
        <p>فیلدهای ستاره‌دار الزامی هستند. پیش از ذخیره، همه ورودی‌ها در سرور بررسی می‌شوند.</p>
    </div>

    <?php if (count($errors) > 0): ?>
        <div class="alert">
            <strong>خبر ذخیره نشد.</strong>
            خطاهای زیر را برطرف کنید.
        </div>
    <?php endif; ?>

    <form method="post" class="card form-card" novalidate>
        <div class="field">
            <label for="title">عنوان خبر *</label>
            <input type="text" id="title" name="title"
                   value="<?php echo htmlspecialchars($title); ?>">
            <?php if (isset($errors['title'])): ?>
                <span class="error"><?php echo $errors['title']; ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="category">دسته‌بندی *</label>
            <select id="category" name="category">
                <option value="">-- انتخاب کنید --</option>
                <?php foreach ($categories as $key => $label): ?>
                    <option value="<?php echo $key; ?>"
                        <?php if ($category === $key) { echo 'selected'; } ?>>
                        <?php echo $label; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?>
                <span class="error"><?php echo $errors['category']; ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="body">متن خبر *</label>
            <textarea id="body" name="body" rows="7"><?php echo htmlspecialchars($body); ?></textarea>
            <?php if (isset($errors['body'])): ?>
                <span class="error"><?php echo $errors['body']; ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="author_email">ایمیل نویسنده *</label>
            <input type="email" id="author_email" name="author_email"
                   dir="ltr" value="<?php echo htmlspecialchars($email); ?>">
            <?php if (isset($errors['author_email'])): ?>
                <span class="error"><?php echo $errors['author_email']; ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="source">آدرس منبع خبر <span class="hint">(اختیاری)</span></label>
            <input type="text" id="source" name="source"
                   dir="ltr" placeholder="https://example.com/news"
                   value="<?php echo htmlspecialchars($source); ?>">
            <?php if (isset($errors['source'])): ?>
                <span class="error"><?php echo $errors['source']; ?></span>
            <?php endif; ?>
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

<footer class="site-footer">
    <div class="wrap">پایگاه خبری دانشگاه — نسخه آزمایشی درس برنامه‌نویسی وب</div>
</footer>
</body>
</html>
