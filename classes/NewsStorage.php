<?php

// تنها کلاسی که با جدول news در بانک اطلاعاتی کار می‌کند.
class NewsStorage
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // تبدیل یک ردیف جدول به شیء Article
    private function toArticle(array $row): Article
    {
        return new Article(
            $row['title'],
            $row['category'],
            $row['body'],
            $row['author_email'],
            (bool) $row['important'],
            $row['created_at'],
            $row['source'] ?? '',
            (int) $row['id']
        );
    }

    // تبدیل چند ردیف به آرایه‌ای از Article
    private function toArticles(array $rows): array
    {
        $articles = [];
        foreach ($rows as $row) {
            $articles[] = $this->toArticle($row);
        }

        return $articles;
    }

    // همه خبر‌ها (جدیدترین اول)
    public function all(): array
    {
        $sql = 'SELECT * FROM news ORDER BY created_at DESC, id DESC';
        $rows = $this->pdo->query($sql)->fetchAll();

        return $this->toArticles($rows);
    }

    // جستجو در عنوان؛ اگر عبارت خالی باشد همه خبر‌ها
    public function search(string $q): array
    {
        return $this->searchFiltered($q);
    }

    // خبر‌های یک دسته
    public function byCategory(string $category): array
    {
        return $this->searchFiltered('', $category);
    }

    // نام قدیمی متد دسته‌بندی؛ برای سازگاری با کد جلسه قبل نگه داشته شد
    public function searchByCategory(string $key): array
    {
        return $this->byCategory($key);
    }

    // جستجو + فیلتر دسته + صفحه‌بندی (تمرین ۵)
    public function searchFiltered(string $q = '', string $category = '', ?int $limit = null, int $offset = 0): array
    {
        [$where, $params] = $this->buildWhere($q, $category);

        $sql = 'SELECT * FROM news' . $where . ' ORDER BY created_at DESC, id DESC';

        if ($limit === null) {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $this->toArticles($stmt->fetchAll());
        }

        $sql .= ' LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $this->toArticles($stmt->fetchAll());
    }

    // تعداد نتیجه‌های جستجو + فیلتر دسته
    public function countFiltered(string $q = '', string $category = ''): int
    {
        [$where, $params] = $this->buildWhere($q, $category);

        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM news' . $where);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    // شرط WHERE مشترک بین جستجو و شمارش
    private function buildWhere(string $q, string $category): array
    {
        $parts = [];
        $params = [];

        if ($q !== '') {
            $parts[] = 'title LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }
        if ($category !== '') {
            $parts[] = 'category = :category';
            $params[':category'] = $category;
        }

        $where = $parts === [] ? '' : ' WHERE ' . implode(' AND ', $parts);

        return [$where, $params];
    }

    // یک خبر با شناسه؛ اگر نبود null
    public function find(int $id): ?Article
    {
        $stmt = $this->pdo->prepare('SELECT * FROM news WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $this->toArticle($row);
    }

    // افزودن خبر؛ شناسه خبر تازه را برمی‌گرداند
    public function add(Article $article): int
    {
        $sql = 'INSERT INTO news '
            . '(title, category, body, author_email, source, important, created_at) '
            . 'VALUES '
            . '(:title, :category, :body, :email, :source, :important, :created_at)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'title'      => $article->title,
            'category'   => $article->category,
            'body'       => $article->body,
            'email'      => $article->email,
            'source'     => $article->source,
            'important'  => $article->important ? 1 : 0,
            'created_at' => $this->toDbDate($article->createdAt),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // ویرایش خبر (بر اساس id خود شیء)
    public function update(Article $article): void
    {
        $sql = 'UPDATE news SET title = :title, category = :category, '
            . 'body = :body, author_email = :email, source = :source, '
            . 'important = :important WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'title'     => $article->title,
            'category'  => $article->category,
            'body'      => $article->body,
            'email'     => $article->email,
            'source'    => $article->source,
            'important' => $article->important ? 1 : 0,
            'id'        => $article->id,
        ]);
    }

    // حذف خبر
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM news WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    // تعداد کل خبر‌ها
    public function count(): int
    {
        $sql = 'SELECT COUNT(*) FROM news';

        return (int) $this->pdo->query($sql)->fetchColumn();
    }

    // تعداد خبر‌های هر دسته (تمرین ۱: GROUP BY)
    public function countByCategory(): array
    {
        $sql = 'SELECT category, COUNT(*) AS total FROM news GROUP BY category';
        $counts = [];
        foreach ($this->pdo->query($sql)->fetchAll() as $row) {
            $counts[$row['category']] = (int) $row['total'];
        }

        return $counts;
    }

    // آیا عنوانی تکراری است؟ (برای ویرایش، id خود خبر را کنار می‌گذاریم)
    public function existsTitle(string $title, int $exceptId = 0): bool
    {
        $title = trim($title);
        if ($title === '') {
            return false;
        }

        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM news WHERE title = :title AND id <> :id');
        $stmt->execute(['title' => $title, 'id' => $exceptId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // تاریخ را به شکل کامل DATETIME آماده می‌کند
    private function toDbDate(string $value): string
    {
        $time = strtotime($value);

        return $time === false ? date('Y-m-d H:i:s') : date('Y-m-d H:i:s', $time);
    }
}
