<?php

class NewsStorage
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file = $file;
    }

    private function readRows(): array
    {
        if (!is_file($this->file)) {
            return [];
        }

        $rows = json_decode((string) file_get_contents($this->file), true);

        return is_array($rows) ? $rows : [];
    }

    public function all(): array
    {
        $articles = [];
        foreach ($this->readRows() as $row) {
            if (is_array($row)) {
                $articles[] = Article::fromArray($row);
            }
        }

        return array_reverse($articles);
    }

    public function search(string $q): array
    {
        if ($q === '') {
            return $this->all();
        }

        $found = [];
        foreach ($this->all() as $article) {
            if (mb_stripos($article->title, $q) !== false) {
                $found[] = $article;
            }
        }

        return $found;
    }

    public function searchByCategory(string $key): array
    {
        $found = [];
        foreach ($this->all() as $article) {
            if ($article->category === $key) {
                $found[] = $article;
            }
        }

        return $found;
    }

    public function count(): int
    {
        return count($this->all());
    }

    public function existsTitle(string $title): bool
    {
        $wanted = mb_strtolower(trim($title));
        if ($wanted === '') {
            return false;
        }

        foreach ($this->all() as $article) {
            if (mb_strtolower(trim($article->title)) === $wanted) {
                return true;
            }
        }

        return false;
    }

    public function add(Article $article): void
    {
        $rows = $this->readRows();
        $rows[] = $article->toArray();
        $json = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        file_put_contents($this->file, $json);
    }
}
