<?php
echo '<meta charset="UTF-8"><pre>';

class Student
{
    public string $name;
    private int $score = 0;

    public function __construct(string $name, int $score)
    {
        $this->name = $name;
        $this->setScore($score);
    }

    public function setScore(int $score): void
    {
        if ($score >= 0 && $score <= 20) {
            $this->score = $score;
        }
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function status(): string
    {
        return $this->score >= 10 ? 'قبول' : 'مردود';
    }

    public function isExcellent(): bool
    {
        return $this->score >= 18;
    }
}

$a = new Student('علی', 17);
$b = new Student('سارا', 8);

echo $a->name . ': ' . $a->status() . "\n";
echo $b->name . ': ' . $b->status() . "\n";

$b->setScore(25);
echo 'نمره سارا بعد از 25: ' . $b->getScore() . "\n";

$c = new Student('مینا', 9);
$c->setScore(19);
echo $c->name . ': ' . $c->status() . ' | ممتاز: ' . ($c->isExcellent() ? 'بله' : 'نه') . "\n";

echo '</pre>';
