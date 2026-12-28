<?php

declare(strict_types=1);

abstract class Student
{
    private const MIN_SCORE = 0.0;
    private const MAX_SCORE = 10.0;

    private string $id;
    private string $name;
    private float $score;

    public function __construct(string $id, string $name, float $score)
    {
        $id = trim($id);
        $name = trim($name);

        if ($id === '') {
            throw new InvalidArgumentException('Mã sinh viên không được trống');
        }
        if ($name === '') {
            throw new InvalidArgumentException('Tên sinh viên không được trống');
        }

        $this->id = $id;
        $this->name = $name;
        $this->updateScore($score);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getScore(): float
    {
        return $this->score;
    }

    public function updateScore(float $score): void
    {
        if ($score < self::MIN_SCORE || $score > self::MAX_SCORE) {
            throw new InvalidScoreException($score);
        }

        $this->score = round($score, 2);
    }

    public function getRank(): string
    {
        return match (true) {
            $this->score >= 8.0 => 'Giỏi',
            $this->score >= 6.5 => 'Khá',
            $this->score >= 5.0 => 'Trung bình',
            default => 'Yếu',
        };
    }

    abstract public function getType(): string;

    abstract public function getTuitionFee(): int;
}
