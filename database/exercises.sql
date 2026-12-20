-- تمرین ۱ جلسه سوم: پرسش‌های SQL در phpMyAdmin (روی دیتابیس news_site)

-- ۱) فقط خبر‌های مهم
SELECT * FROM news WHERE important = 1;

-- ۲) خبر‌های یک دسته
SELECT * FROM news WHERE category = 'science';

-- ۳) آخرین دو خبر
SELECT * FROM news ORDER BY created_at DESC, id DESC LIMIT 2;

-- ۴) تعداد خبر‌های هر دسته
SELECT category, COUNT(*) AS total FROM news GROUP BY category;

-- ۵) جستجو در عنوان (همان جستجوی سایت)
SELECT * FROM news WHERE title LIKE '%فوتسال%';
