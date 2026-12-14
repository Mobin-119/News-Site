<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$genders = [
    'female' => 'زن',
    'male'   => 'مرد',
];

$interests = [
    'sport'     => 'ورزش',
    'art'       => 'هنر',
    'tech'      => 'فناوری',
    'literature' => 'ادبیات',
];

$errors = [];

$mode = 'login';
if (isset($_REQUEST['mode']) && $_REQUEST['mode'] === 'register') {
    $mode = 'register';
}

$next = '';
if (isset($_REQUEST['next']) && $_REQUEST['next'] === 'add_news.php') {
    $next = 'add_news.php';
}

$name      = '';
$email     = '';
$gender    = '';
$selected  = [];
$agree     = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($mode === 'login') {
        if ($email === '' || $password === '') {
            $errors['login'] = 'ایمیل و رمز عبور را بنویسید.';
        } else {
            $users = [];
            $file = __DIR__ . '/data/users.json';
            if (is_file($file)) {
                $users = json_decode(file_get_contents($file), true);
                if (!is_array($users)) {
                    $users = [];
                }
            }

            $found = null;
            foreach ($users as $user) {
                if (mb_strtolower($user['email'] ?? '') === mb_strtolower($email)) {
                    $found = $user;
                    break;
                }
            }

            if ($found === null || !password_verify($password, $found['password'] ?? '')) {
                $errors['login'] = 'ایمیل یا رمز عبور درست نیست.';
            } else {
                $_SESSION['user'] = [
                    'name'  => $found['name'] ?? '',
                    'email' => $found['email'] ?? '',
                ];

                header('Location: ' . ($next !== '' ? 'add_news.php' : 'index.php'));
                exit;
            }
        }
    } else {
        $name     = trim($_POST['name'] ?? '');
        $confirm  = $_POST['confirm'] ?? '';
        $gender   = $_POST['gender'] ?? '';
        $selected = $_POST['interests'] ?? [];
        $agree    = isset($_POST['agree']);

        if (!is_array($selected)) {
            $selected = [];
        }

        if ($name === '') {
            $errors['name'] = 'نام و نام خانوادگی را بنویسید.';
        } elseif (mb_strlen($name) < 3) {
            $errors['name'] = 'نام باید حداقل ۳ حرف باشد.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'ایمیل معتبر نیست.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'رمز عبور باید حداقل ۸ کاراکتر باشد.';
        } elseif (!preg_match('/[A-Za-z]/', $password)) {
            $errors['password'] = 'رمز عبور باید حداقل یک حرف انگلیسی داشته باشد.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'رمز عبور باید حداقل یک عدد داشته باشد.';
        }

        if ($confirm !== $password) {
            $errors['confirm'] = 'تکرار رمز با رمز عبور یکسان نیست.';
        }

        if (!array_key_exists($gender, $genders)) {
            $errors['gender'] = 'جنسیت را انتخاب کنید.';
        }

        if (count(array_diff($selected, array_keys($interests))) > 0) {
            $errors['interests'] = 'گزینه علاقه‌مندی‌ها معتبر نیست.';
        }

        if (!$agree) {
            $errors['agree'] = 'برای ثبت‌نام باید قوانین سایت را بپذیرید.';
        }

        $file = __DIR__ . '/data/users.json';
        if (!isset($errors['email']) && is_file($file)) {
            $users = json_decode(file_get_contents($file), true);
            if (is_array($users)) {
                foreach ($users as $user) {
                    if (mb_strtolower($user['email'] ?? '') === mb_strtolower($email)) {
                        $errors['email'] = 'با این ایمیل قبلاً ثبت‌نام شده است.';
                        break;
                    }
                }
            }
        }

        if (count($errors) === 0) {
            $users = json_decode(file_get_contents($file), true);
            if (!is_array($users)) {
                $users = [];
            }

            $users[] = [
                'name'       => $name,
                'email'      => $email,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'gender'     => $gender,
                'interests'  => array_values($selected),
                'created_at' => date('Y-m-d H:i'),
            ];

            file_put_contents($file, json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

            header('Location: register.php?mode=login&registered=1');
            exit;
        }
    }
}

$registered = isset($_GET['registered']);
$nextParam  = $next !== '' ? '&next=' . $next : '';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ثبت‌نام یا ورود</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php $active = 'auth'; require __DIR__ . '/header.php'; ?>

<main class="wrap narrow">
    <div class="page-head">
        <h1>ثبت‌نام یا ورود</h1>
        <p>اگر حساب دارید وارد شوید. اگر ندارید، یک حساب تازه بسازید.</p>
    </div>

    <?php if ($registered): ?>
        <div class="success">حساب شما ساخته شد. حالا با همان ایمیل و رمز وارد شوید.</div>
    <?php endif; ?>

    <div class="tabs">
        <a href="register.php?mode=login<?php echo $nextParam; ?>"
           class="<?php echo $mode === 'login' ? 'active' : ''; ?>">ورود</a>
        <a href="register.php?mode=register<?php echo $nextParam; ?>"
           class="<?php echo $mode === 'register' ? 'active' : ''; ?>">ساخت حساب جدید</a>
    </div>

    <?php if (count($errors) > 0 && $mode === 'login'): ?>
        <div class="alert">
            <strong>ورود انجام نشد.</strong>
            <?php echo $errors['login']; ?>
        </div>
    <?php elseif (count($errors) > 0): ?>
        <div class="alert">
            <strong>ثبت‌نام انجام نشد.</strong>
            خطاهای زیر را برطرف کنید.
        </div>
    <?php endif; ?>

    <form method="post" class="card form-card" novalidate>
        <input type="hidden" name="mode" value="<?php echo $mode; ?>">
        <?php if ($next !== ''): ?>
            <input type="hidden" name="next" value="<?php echo htmlspecialchars($next); ?>">
        <?php endif; ?>

        <?php if ($mode === 'register'): ?>
            <div class="field">
                <label for="name">نام و نام خانوادگی *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
                <?php if (isset($errors['name'])): ?>
                    <span class="error"><?php echo $errors['name']; ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="field">
            <label for="email">ایمیل *</label>
            <input type="email" id="email" name="email" dir="ltr"
                   value="<?php echo htmlspecialchars($email); ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="error"><?php echo $errors['email']; ?></span>
            <?php endif; ?>
        </div>

        <div class="field">
            <label for="password">رمز عبور *</label>
            <input type="password" id="password" name="password" dir="ltr">
            <?php if (isset($errors['password'])): ?>
                <span class="error"><?php echo $errors['password']; ?></span>
            <?php endif; ?>
        </div>

        <?php if ($mode === 'register'): ?>
            <div class="field">
                <label for="confirm">تکرار رمز عبور *</label>
                <input type="password" id="confirm" name="confirm" dir="ltr">
                <?php if (isset($errors['confirm'])): ?>
                    <span class="error"><?php echo $errors['confirm']; ?></span>
                <?php endif; ?>
            </div>
            <p class="hint-line">رمز عبور حداقل ۸ کاراکتر باشد و هم حرف و هم عدد داشته باشد.</p>

            <div class="field">
                <label>جنسیت *</label>
                <div class="options">
                    <?php foreach ($genders as $key => $label): ?>
                        <label>
                            <input type="radio" name="gender" value="<?php echo $key; ?>"
                                <?php if ($gender === $key) { echo 'checked'; } ?>>
                            <?php echo $label; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <span class="error"><?php echo $errors['gender']; ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label>علاقه‌مندی‌ها</label>
                <div class="options">
                    <?php foreach ($interests as $key => $label): ?>
                        <label>
                            <input type="checkbox" name="interests[]" value="<?php echo $key; ?>"
                                <?php if (in_array($key, $selected)) { echo 'checked'; } ?>>
                            <?php echo $label; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?>
                    <span class="error"><?php echo $errors['interests']; ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label class="check">
                    <input type="checkbox" name="agree" value="1"
                        <?php if ($agree) { echo 'checked'; } ?>>
                    قوانین سایت را می‌پذیرم.
                </label>
                <?php if (isset($errors['agree'])): ?>
                    <span class="error"><?php echo $errors['agree']; ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <button type="submit"><?php echo $mode === 'login' ? 'ورود' : 'ساخت حساب'; ?></button>
    </form>
</main>

<footer class="site-footer">
    <div class="wrap">پایگاه خبری دانشگاه — نسخه آزمایشی درس برنامه‌نویسی وب</div>
</footer>
</body>
</html>
