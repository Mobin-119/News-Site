<?php
echo '<meta charset="UTF-8"><pre>';

// فرض کنید کاربر در فیلد ایمیل این متن را نوشته است
$email = "' OR '1'='1";

// روش خطرناک: چسباندن ورودی کاربر به متن SQL
$bad = "SELECT * FROM users WHERE email = '$email'";
echo "روش خطرناک:\n" . $bad . "\n\n";

// روش درست: SQL و مقدار جدا از هم فرستاده می‌شوند
$good = 'SELECT * FROM users WHERE email = :email';
echo "روش درست:\n" . $good . "\n";
echo 'مقدار (جداگانه و فقط به عنوان داده): ' . $email . "\n";

echo '</pre>';
