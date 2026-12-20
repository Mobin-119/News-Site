<?php

// کار با جدول users
class UserStorage
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // آیا کاربری با این ایمیل وجود دارد؟
    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // پیدا کردن کاربر با ایمیل؛ اگر نبود null
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    // ساخت کاربر جدید؛ رمز عبور به صورت هش ذخیره می‌شود
    public function create(
        string $name,
        string $email,
        string $password,
        string $gender,
        array $interests
    ): int {
        $sql = 'INSERT INTO users '
            . '(name, email, password_hash, gender, interests) '
            . 'VALUES (:name, :email, :hash, :gender, :interests)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'name'      => $name,
            'email'     => $email,
            'hash'      => password_hash($password, PASSWORD_DEFAULT),
            'gender'    => $gender,
            'interests' => implode(',', $interests),
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
