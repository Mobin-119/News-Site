<?php
require_once __DIR__ . '/includes/init.php';

if (isset($_SESSION['user'])) {
    redirect('index.php');
}

$genders = [
    'female' => 'زن',
    'male'   => 'مرد',
];

$interests = [
    'sport'      => 'ورزش',
    'art'        => 'هنر',
    'tech'       => 'فناوری',
    'literature' => 'ادبیات',
];

$mode = ($_REQUEST['mode'] ?? '') === 'register' ? 'register' : 'login';
$next = ($_REQUEST['next'] ?? '') === 'add_news.php' ? 'add_news.php' : '';

$validator = new Validator();

$name = '';
$email = '';
$gender = '';
$selected = [];
$agree = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = post_text('email');
    $password = post_text('password', false);

    $usersFile = __DIR__ . '/data/users.json';
    $users = [];
    if (is_file($usersFile)) {
        $users = json_decode((string) file_get_contents($usersFile), true);
        if (!is_array($users)) {
            $users = [];
        }
    }

    if ($mode === 'login') {
        $validator->check('login', $email !== '' && $password !== '', 'ایمیل و رمز عبور را بنویسید.');

        if (!$validator->hasErrors()) {
            $found = null;
            foreach ($users as $user) {
                if (mb_strtolower($user['email'] ?? '') === mb_strtolower($email)) {
                    $found = $user;
                    break;
                }
            }

            $ok = $found !== null && password_verify($password, $found['password'] ?? '');
            $validator->check('login', $ok, 'ایمیل یا رمز عبور درست نیست.');

            if (!$validator->hasErrors()) {
                $_SESSION['user'] = [
                    'name'  => $found['name'] ?? '',
                    'email' => $found['email'] ?? '',
                ];
                redirect($next !== '' ? 'add_news.php' : 'index.php');
            }
        }
    } else {
        $name = post_text('name');
        $confirm = post_text('confirm', false);
        $gender = post_text('gender');
        $selected = post_list('interests');
        $agree = isset($_POST['agree']);

        $validator->required('name', $name, 'نام و نام خانوادگی را بنویسید.');
        $validator->length('name', $name, 3, 50, 'نام باید بین ۳ تا ۵۰ حرف باشد.');
        $validator->email('email', $email, 'ایمیل معتبر نیست.');
        $validator->check('password', strlen($password) >= 8, 'رمز عبور باید حداقل ۸ کاراکتر باشد.');
        $validator->check('password', (bool) preg_match('/[A-Za-z]/', $password), 'رمز عبور باید حداقل یک حرف انگلیسی داشته باشد.');
        $validator->check('password', (bool) preg_match('/[0-9]/', $password), 'رمز عبور باید حداقل یک عدد داشته باشد.');
        $validator->check('confirm', $confirm === $password, 'تکرار رمز با رمز عبور یکسان نیست.');
        $validator->inList('gender', $gender, array_keys($genders), 'جنسیت را انتخاب کنید.');
        $validator->check('interests', count(array_diff($selected, array_keys($interests))) === 0, 'گزینه علاقه‌مندی‌ها معتبر نیست.');
        $validator->check('agree', $agree, 'برای ثبت‌نام باید قوانین سایت را بپذیرید.');

        $taken = false;
        foreach ($users as $user) {
            if (mb_strtolower($user['email'] ?? '') === mb_strtolower($email)) {
                $taken = true;
                break;
            }
        }
        $validator->check('email', !$taken, 'با این ایمیل قبلاً ثبت‌نام شده است.');

        if (!$validator->hasErrors()) {
            $users[] = [
                'name'       => $name,
                'email'      => $email,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'gender'     => $gender,
                'interests'  => array_values($selected),
                'created_at' => date('Y-m-d H:i'),
            ];

            file_put_contents($usersFile, json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

            redirect('register.php?mode=login&registered=1' . ($next !== '' ? '&next=' . $next : ''));
        }
    }
}

$registered = isset($_GET['registered']);
$nextParam = $next !== '' ? '&next=' . $next : '';
$pageTitle = 'ثبت‌نام یا ورود — پایگاه خبری دانشگاه ملی مهارت';

require __DIR__ . '/includes/header.php';
?>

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

    <?php if ($validator->hasErrors() && $mode === 'login'): ?>
        <div class="alert">
            <strong>ورود انجام نشد.</strong>
            <?php echo e($validator->error('login')); ?>
        </div>
    <?php elseif ($validator->hasErrors()): ?>
        <div class="alert">
            <strong>ثبت‌نام انجام نشد.</strong>
            خطاهای زیر را برطرف کنید.
        </div>
    <?php endif; ?>

    <form method="post" class="card form-card" novalidate>
        <input type="hidden" name="mode" value="<?php echo e($mode); ?>">
        <?php if ($next !== ''): ?>
            <input type="hidden" name="next" value="<?php echo e($next); ?>">
        <?php endif; ?>

        <?php if ($mode === 'register'): ?>
            <div class="field">
                <label for="name">نام و نام خانوادگی *</label>
                <input type="text" id="name" name="name" value="<?php echo e($name); ?>">
                <?php show_error($validator->error('name')); ?>
            </div>
        <?php endif; ?>

        <div class="field">
            <label for="email">ایمیل *</label>
            <input type="email" id="email" name="email" dir="ltr"
                   value="<?php echo e($email); ?>">
            <?php show_error($validator->error('email')); ?>
        </div>

        <div class="field">
            <label for="password">رمز عبور *</label>
            <input type="password" id="password" name="password" dir="ltr">
            <?php show_error($validator->error('password')); ?>
        </div>

        <?php if ($mode === 'register'): ?>
            <div class="field">
                <label for="confirm">تکرار رمز عبور *</label>
                <input type="password" id="confirm" name="confirm" dir="ltr">
                <?php show_error($validator->error('confirm')); ?>
            </div>
            <p class="hint-line">رمز عبور حداقل ۸ کاراکتر باشد و هم حرف و هم عدد داشته باشد.</p>

            <div class="field">
                <label>جنسیت *</label>
                <div class="options">
                    <?php foreach ($genders as $key => $label): ?>
                        <label>
                            <input type="radio" name="gender" value="<?php echo e($key); ?>"
                                <?php if ($gender === $key) { echo 'checked'; } ?>>
                            <?php echo e($label); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php show_error($validator->error('gender')); ?>
            </div>

            <div class="field">
                <label>علاقه‌مندی‌ها</label>
                <div class="options">
                    <?php foreach ($interests as $key => $label): ?>
                        <label>
                            <input type="checkbox" name="interests[]" value="<?php echo e($key); ?>"
                                <?php if (in_array($key, $selected, true)) { echo 'checked'; } ?>>
                            <?php echo e($label); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php show_error($validator->error('interests')); ?>
            </div>

            <div class="field">
                <label class="check">
                    <input type="checkbox" name="agree" value="1"
                        <?php if ($agree) { echo 'checked'; } ?>>
                    قوانین سایت را می‌پذیرم.
                </label>
                <?php show_error($validator->error('agree')); ?>
            </div>
        <?php endif; ?>

        <button type="submit"><?php echo $mode === 'login' ? 'ورود' : 'ساخت حساب'; ?></button>
    </form>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
