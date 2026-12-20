<div align="center">

# 📰 پایگاه خبری دانشگاه

### استاد گرامی، سلام 🌹

این پروژه را برای درس **برنامه‌نویسی وب** و بر پایهٔ دو جزوهٔ «پروژه‌محور ۱: فرم‌ها و اعتبارسنجی» و «پروژه‌محور ۲: توابع و شی‌گرایی» نوشته‌ام.
در جلسهٔ اول فرم‌ها و اعتبارسنجی را ساختم. در جلسهٔ دوم کد را بدون تغییر ظاهر و کارکرد مرتب کردم و کد تکراری را در فایل‌های مشترک، تابع و کلاس گذاشتم. در جلسهٔ سوم خبر‌ها و کاربران را از فایل JSON به بانک اطلاعاتی MySQL منتقل کردم و با PDO به آن وصل شدم.
امیدوارم از دیدنش لذت ببرید.

<br>

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%20%2F%20PDO-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-Apache-FB7A24?style=for-the-badge&logo=apache&logoColor=white)
![No Framework](https://img.shields.io/badge/Framework-None-2ea44f?style=for-the-badge)
![RTL](https://img.shields.io/badge/Layout-RTL%20%2F%20Persian-1f6feb?style=for-the-badge)
![Vazir](https://img.shields.io/badge/Font-Vazir-9c27b0?style=for-the-badge)

</div>

<div dir="rtl" align="right">

## ✨ در یک نگاه

سایت خبری دانشگاه با **PHP خالص** و بدون هیچ فریم‌ورک یا کتابخانه ساخته شده است. خبر‌ها و کاربران در بانک اطلاعاتی **MySQL** (دیتابیس `news_site`) ذخیره می‌شوند و اتصال با **PDO** و Prepared Statement انجام می‌شود. همهٔ بررسی‌های فرم در سمت **سرور** است. ظاهر سایت فارسی، راست‌به‌چپ و با فونت **وزیر** است.

<div align="center">

| ویژگی | وضعیت |
| :---: | :---: |
| ثبت خبر فقط برای کاربر عضو | ✅ |
| صفحهٔ یکپارچهٔ ورود و ثبت‌نام | ✅ |
| اعتبارسنجی کامل سمت سرور | ✅ |
| جستجو در عنوان خبر | ✅ |
| فیلتر دسته‌بندی | ✅ |
| تاریخ شمسی و رقم فارسی | ✅ |
| نمایش در گوشی و دسکتاپ | ✅ |
| ویرایش و حذف خبر (فقط کاربر واردشده) | ✅ |
| صفحهٔ هر خبر و صفحه‌بندی (۵ خبر در صفحه) | ✅ |

</div>

<br>

## 🗂 ساختار پروژه

<div dir="ltr" align="left">

```text
news-site/
├── index.php            صفحهٔ اصلی: فهرست، جستجو، فیلتر، شمارش، صفحه‌بندی
├── news.php             نمایش کامل یک خبر (news.php?id=…)
├── add_news.php         فرم ثبت خبر + اعتبارسنجی
├── edit_news.php        فرم ویرایش خبر
├── delete_news.php      حذف خبر (فقط با POST)
├── register.php         صفحهٔ مشترک ورود و ساخت حساب
├── logout.php           پایان نشست
├── includes/
│   ├── init.php         بارگذاری همهٔ فایل‌های مشترک
│   ├── config.php       تنظیمات اتصال به MySQL
│   ├── functions.php    توابع کمکی (e، post_text، validate_news، …)
│   ├── news_form.php    فرم مشترک ثبت و ویرایش خبر
│   ├── header.php       بالای همهٔ صفحه‌ها
│   └── footer.php       پایین همهٔ صفحه‌ها
├── classes/
│   ├── Database.php     اتصال PDO (فقط یک بار)
│   ├── Article.php      یک خبر (با id)
│   ├── Validator.php    بررسی ورودی فرم‌ها
│   ├── NewsStorage.php  خواندن، جستجو و ذخیرهٔ خبر‌ها در MySQL
│   └── UserStorage.php  خواندن و ذخیرهٔ کاربران در MySQL
├── database/
│   ├── schema.sql       ساخت جدول‌های news و users
│   └── exercises.sql    پرسش‌های تمرین ۱ جلسهٔ سوم
├── lab/                 آزمایش‌های جدا برای هر بخش جزوه
│   ├── functions_demo.php       آزمایش توابع جلسهٔ دوم
│   ├── class_demo.php           آزمایش کلاس‌ها
│   ├── article_test.php         آزمایش کلاس Article با بانک اطلاعاتی
│   ├── validator_test.php       آزمایش کلاس Validator
│   ├── pdo_basic.php            نخستین اتصال PDO (جزوهٔ جلسهٔ سوم)
│   ├── injection_demo.php       نمایش SQL Injection و Prepared Statement
│   └── migrate_json_to_db.php   انتقال یک‌بارهٔ دادهٔ JSON به MySQL
├── style.css            همهٔ ظاهر سایت (کارت خبر، دکمه‌ها، صفحه‌بندی، …)
├── fonts/               فونت وزیر (Regular، Medium، Bold)
└── data/                دادهٔ قدیمی JSON (فقط برای انتقال یک‌باره)
```

</div>

<br>

## ⚙️ نحوهٔ کارکرد

**۱. خواندن خبر‌ها**
`index.php` از کلاس `NewsStorage` خبر‌ها را می‌خواهد. این کلاس تنها جایی است که با جدول `news` کار می‌کند. همهٔ کوئری‌ها با `prepare` و `execute` نوشته شده‌اند. جدیدترین خبر بالا می‌آید و بعد جستجو، فیلتر دسته و صفحه‌بندی (۵ خبر در صفحه) اعمال می‌شود.

**۲. ثبت خبر**
`add_news.php` اول نشست را بررسی می‌کند. کاربر مهمان به صفحهٔ ورود فرستاده می‌شود. بعد از پر کردن فرم، هر فیلد با تابع مشترک `validate_news` بررسی می‌شود. اگر خطایی نبود، خبر با یک `INSERT` به جدول `news` اضافه می‌شود و کاربر با `header('Location: ...')` به صفحهٔ اصلی برمی‌گردد. `edit_news.php` و `delete_news.php` هم فقط برای کاربر واردشده باز هستند.

**۳. ورود و ثبت‌نام**
یک صفحه با دو زبانه: «ورود» و «ساخت حساب جدید». ثبت‌نام با کلاس `UserStorage` در جدول `users` ذخیره می‌شود. رمز با `password_hash` هش و با `password_verify` بررسی می‌شود. بعد از ورود، ایمیل کاربر در فرم ثبت خبر پیش‌پر می‌شود و دکمهٔ «خروج» جای «ورود / ثبت‌نام» می‌آید.

<div dir="ltr" align="left">

```text
مهمان ──▶ add_news.php ──▶ register.php?mode=login&next=add_news.php
                                  │
                            ورود موفق
                                  ▼
                            add_news.php ──▶ ذخیره در جدول news ──▶ index.php
```

</div>

**۴. نمایش تاریخ**
تاریخ‌ها میلادی ذخیره می‌شوند. تابع `g2j` آن‌ها را به شمسی تبدیل می‌کند و `fa_number` رقم‌ها را فارسی می‌کند: «۲۲ آذر ۱۴۰۵ ساعت ۱۶:۰۰». هر دو تابع حالا در `includes/functions.php` هستند.

<br>

## 🛡 اعتبارسنجی فرم‌ها

<div align="center">

| فیلد | قاعده |
| :---: | :---: |
| نام و نام خانوادگی | خالی نباشد، بین ۳ تا ۵۰ حرف |
| ایمیل (ثبت‌نام) | با `FILTER_VALIDATE_EMAIL` بررسی و یکتا باشد |
| رمز عبور | حداقل ۸ کاراکتر، هم حرف و هم عدد |
| تکرار رمز | با رمز اصلی یکسان باشد |
| جنسیت | یکی از گزینه‌های مجاز |
| علاقه‌مندی‌ها | فقط از فهرست مجاز |
| قوانین | باید پذیرفته شود |
| عنوان خبر | بین ۵ تا ۱۰۰ حرف و تکراری نباشد |
| دستهٔ خبر | یکی از چهار دستهٔ مجاز |
| متن خبر | حداقل ۲۰ حرف |
| آدرس منبع | اختیاری، ولی اگر پر شد با `FILTER_VALIDATE_URL` بررسی شود |

</div>

همهٔ خروجی‌ها با `htmlspecialchars` چاپ می‌شوند تا کاربر نتواند کد تزریق کند. مقدارهای قبلی فرم هم بعد از خطا حفظ می‌شوند.

<br>

## 📋 تمرین‌های صفحهٔ ۲۱ جزوه

<div align="center">

| # | تمرین | انجام شد |
| :-: | :---: | :---: |
| ۱ | کامل کردن `register.php` | ✅ |
| ۲ | افزودن فیلد اختیاری «منبع خبر» با `FILTER_VALIDATE_URL` | ✅ |
| ۳ | جلوگیری از ثبت دو خبر با عنوان یکسان | ✅ |
| ۴ | نمایش تعداد نتیجه‌ها در صفحهٔ اصلی | ✅ |
| ۵ | لینک دسته‌بندی بالای صفحه با فیلتر GET | ✅ |

</div>

<br>

## 🧩 بازنویسی جلسهٔ دوم

در جلسهٔ دوم هیچ چیز از ظاهر و کارکرد سایت عوض نشد. فقط کد تکراری جمع شد. بالای هر صفحه حالا همین دو خط است:

<div dir="ltr" align="left">

```php
require_once __DIR__ . '/includes/init.php';

$storage = new NewsStorage(Database::connect());
```

</div>

<div align="center">

| ابزار | کاری که کرد | کجا |
| :---: | :---: | :---: |
| `require` و `__DIR__` | سربرگ و پایین صفحه یک بار نوشته شد | `includes/header.php` |
| تابع | کارهای تکراری مثل امن کردن متن و خواندن فرم | `includes/functions.php` |
| کلاس `Article` | هر خبر یک شیء شد: عنوان، دسته، متن، منبع، تاریخ | `classes/Article.php` |
| کلاس `Validator` | قاعدهٔ هر فیلد یک خط شد | `classes/Validator.php` |
| کلاس `NewsStorage` | تنها جایی که فایل خبر‌ها خوانده و نوشته می‌شود | `classes/NewsStorage.php` |
| `init.php` | همهٔ چیزهای مشترک با یک `require_once` | `includes/init.php` |

</div>

توابع پرکاربرد:

<div dir="ltr" align="left">

```php
e($text);                 // امن کردن متن برای چاپ در HTML
post_text('title');       // خواندن امن یک فیلد فرم
post_list('interests');   // خواندن چک‌باکس‌های چندتایی
get_categories();         // دسته‌های مجاز خبر
redirect('index.php');    // هدایت کاربر + exit
show_error($msg);         // چاپ خطای قرمز زیر فیلد
```

</div>

متدهای تازه برای تمرین‌های این جلسه:

<div dir="rtl" align="right">

• `Article::shortBody()` متن خبر را در صفحهٔ اصلی به ۱۵۰ نویسه کوتاه می‌کند.

• `Validator::url()` آدرس منبع خبر را با `FILTER_VALIDATE_URL` بررسی می‌کند.

• `NewsStorage::count()` تعداد کل خبر‌ها را می‌دهد.

• `NewsStorage::searchByCategory()` خبر‌های یک دسته را برمی‌گرداند (نام تازه‌اش `byCategory()` است).

• `NewsStorage::existsTitle()` می‌گوید عنوانی تکراری است یا نه.

• `NewsStorage::searchFiltered()` و `countFiltered()` جستجو، دسته و صفحه‌بندی را با هم انجام می‌دهند.

</div>

فایل‌های پوشهٔ `lab/` هر بخش جزوه را جدا آزمایش می‌کنند. برای دیدن خروجی‌شان کافی است در مرورگر بازشان کنید: `lab/functions_demo.php`، `lab/class_demo.php`، `lab/article_test.php`، `lab/validator_test.php` و `lab/pdo_basic.php`.

<br>

## 🚀 اجرا

<div dir="rtl" align="right">

۱. پوشهٔ `news-site` را داخل `C:\xampp\htdocs` بگذارید.

۲. در XAMPP سرویس **Apache** و **MySQL** را روشن کنید.

۳. در مرورگر `http://localhost/phpmyadmin` را باز کنید و دیتابیس `news_site` را با کدگذاری `utf8mb4_unicode_ci` بسازید.

۴. در تب SQL دیتابیس، محتوای `database/schema.sql` را اجرا کنید تا جدول‌های `news` و `users` ساخته شوند.

۵. در مرورگر باز کنید:

</div>

<div dir="ltr" align="left">

```text
http://localhost/news-site/
```

</div>

اگر خبر‌های قدیمی JSON را دارید، یک بار `lab/migrate_json_to_db.php` را در مرورگر باز کنید تا خبر‌ها و کاربران قدیمی به جدول‌ها منتقل شوند. اجرای دوبارهٔ آن خبر‌ها را تکراری می‌کند. به Composer یا `npm` نیازی نیست.

<br>

## 🔐 نکته‌های امنیتی

<div dir="rtl" align="right">

• رمز‌ها هرگز به صورت متن ساده ذخیره نمی‌شوند؛ در ستون `password_hash` هش می‌شوند.

• همهٔ کوئری‌های برنامه با `prepare` و `execute` نوشته شده‌اند تا جلوی SQL Injection گرفته شود.

• حذف خبر فقط با POST انجام می‌شود، نه با لینک ساده.

• `data/users.json` در `.gitignore` است و همراه کد منتشر نمی‌شود.

• هر فرم یک بررسی سمت سرور دارد؛ بررسی سمت مرورگر فقط برای راحتی است.

• صفحهٔ ثبت، ویرایش و حذف خبر برای کاربر مهمان باز نمی‌شود.

• بعد از هر `header('Location: ...')` دستور `exit` اجرا می‌شود.

</div>

<br>

## 🗄 جلسهٔ سوم: MySQL و PDO

خبر‌ها و کاربران از فایل JSON به بانک اطلاعاتی MySQL منتقل شدند:

<div dir="rtl" align="right">

• `includes/config.php` اطلاعات اتصال را نگه می‌دارد.

• کلاس `Database` اتصال PDO را فقط یک بار می‌سازد و `NewsStorage` و `UserStorage` از آن استفاده می‌کنند.

• `NewsStorage` حالا به جای فایل با جدول `news` کار می‌کند: `all`، `search`، `byCategory`، `find`، `add`، `update`، `delete`، `count`، `countByCategory` و `existsTitle`.

• `edit_news.php` و `delete_news.php` اضافه شدند و فرم ثبت و ویرایش در `includes/news_form.php` یکی شد.

• `register.php` ثبت‌نام و ورود را در جدول `users` انجام می‌دهد.

• فایل‌های آزمایشی `lab/pdo_basic.php`، `lab/injection_demo.php` و `lab/migrate_json_to_db.php` اضافه شدند.

• ستون `source` (منبع خبر) از جلسهٔ قبل در جدول `news` هم نگه داشته شد.

</div>

تمرین‌های جلسهٔ سوم:

<div align="center">

| # | تمرین | انجام شد |
| :-: | :---: | :---: |
| ۱ | پرسش‌های SQL در phpMyAdmin (`database/exercises.sql`) | ✅ |
| ۲ | صفحهٔ `news.php?id=…` و لینک شدن عنوان خبر‌ها | ✅ |
| ۳ | متد `byCategory()` و فیلتر `?cat=` | ✅ |
| ۴ | طراحی جدول `comments` روی کاغذ | ✅ (در پایین) |
| ۵ | صفحه‌بندی با ۵ خبر در هر صفحه و `?page=` | ✅ |

</div>

طراحی جدول `comments` (تمرین ۴):

<div dir="ltr" align="left">

```sql
id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
news_id      INT UNSIGNED NOT NULL        -- FK to news.id
user_id      INT UNSIGNED NULL            -- optional: comment writer
name         VARCHAR(50) NOT NULL         -- author name
body         TEXT NOT NULL                -- comment text
approved     TINYINT NOT NULL DEFAULT 0   -- 1 = approved
created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
```

</div>

هر نظر با ستون `news_id` به خبر خودش وصل می‌شود.

<br>

## 🎨 ظاهر

<div dir="rtl" align="right">

• فونت **وزیر** به صورت محلی در `fonts/` و با `@font-face` بارگذاری می‌شود.

• سربرگ: لوگو سمت راست، دکمه‌های «ثبت خبر»، «ورود / ثبت‌نام» و «صفحه اصلی» سمت چپ.

• کارت خبر: دسته، تاریخ شمسی، عنوان، خلاصهٔ متن و در صورت وجود، لینک منبع.

• دکمه‌های «ویرایش» و «حذف» فقط برای کاربر واردشده، کنار هم در پایین سمت چپ کارت خبر می‌آیند.

• خبرهای مهم نشان «مهم» می‌گیرند.

• برای عرض‌های کم یک چیدمان سادهٔ تک‌ستونی آماده شده است.

</div>

</div>

---

<div align="center">

**با احترام، مبین همت**

ساخته‌شده با PHP خالص و MySQL — بدون فریم‌ورک 🐘

</div>
