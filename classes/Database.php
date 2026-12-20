<?php

// ساخت و نگه داشتن اتصال به بانک اطلاعاتی (فقط یک بار وصل می‌شود)
class Database
{
    private static ?PDO $pdo = null;

    public static function connect(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $ex) {
                // فقط برای کلاس؛ در سایت واقعی پیام فنی را نشان ندهید
                die('اتصال به بانک اطلاعاتی ممکن نشد. آیا MySQL روشن است؟ ' . htmlspecialchars($ex->getMessage()));
            }
        }

        return self::$pdo;
    }
}
