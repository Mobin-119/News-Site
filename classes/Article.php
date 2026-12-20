<?php

class Article
{
    public string $title;
    public string $category;
    public string $body;
    public string $email;
    public bool $important;
    public string $source;
    public string $createdAt;
    public int $id;

    public function __construct(
        string $title,
        string $category,
        string $body,
        string $email,
        bool $important,
        string $createdAt = '',
        string $source = '',
        int $id = 0
    ) {
        $this->title = $title;
        $this->category = $category;
        $this->body = $body;
        $this->email = $email;
        $this->important = $important;
        $this->source = $source;
        $this->createdAt = $createdAt !== '' ? $createdAt : date('Y-m-d H:i:s');
        $this->id = $id;
    }

    public function categoryLabel(): string
    {
        $categories = get_categories();

        return $categories[$this->category] ?? 'بدون دسته';
    }

    public function shortBody(int $length = 150): string
    {
        if (mb_strlen($this->body) <= $length) {
            return $this->body;
        }

        return mb_substr($this->body, 0, $length) . '…';
    }

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'category'   => $this->category,
            'body'       => $this->body,
            'email'      => $this->email,
            'source'     => $this->source,
            'important'  => $this->important,
            'created_at' => $this->createdAt,
        ];
    }

    public static function fromArray(array $data): Article
    {
        return new Article(
            $data['title'] ?? '',
            $data['category'] ?? '',
            $data['body'] ?? '',
            $data['email'] ?? '',
            (bool) ($data['important'] ?? false),
            $data['created_at'] ?? '',
            $data['source'] ?? '',
            (int) ($data['id'] ?? 0)
        );
    }
}
