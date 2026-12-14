<?php

class Validator
{
    private array $errors = [];

    private function fail(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function required(string $field, string $value, string $msg): void
    {
        if ($value === '') {
            $this->fail($field, $msg);
        }
    }

    public function length(string $field, string $value, int $min, int $max, string $msg): void
    {
        $len = mb_strlen($value);
        if ($len < $min || $len > $max) {
            $this->fail($field, $msg);
        }
    }

    public function email(string $field, string $value, string $msg): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->fail($field, $msg);
        }
    }

    public function url(string $field, string $value, string $msg): void
    {
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
            $this->fail($field, $msg);
        }
    }

    public function inList(string $field, string $value, array $allowed, string $msg): void
    {
        if (!in_array($value, $allowed, true)) {
            $this->fail($field, $msg);
        }
    }

    public function check(string $field, bool $ok, string $msg): void
    {
        if (!$ok) {
            $this->fail($field, $msg);
        }
    }

    public function hasErrors(): bool
    {
        return count($this->errors) > 0;
    }

    public function error(string $field): string
    {
        return $this->errors[$field] ?? '';
    }
}
