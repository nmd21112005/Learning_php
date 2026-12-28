<?php

declare(strict_types=1);

class InvalidScoreException extends StudentException
{
    public function __construct(float $score)
    {
        parent::__construct("Điểm {$score} không hợp lệ (phải từ 0 đến 10)");
    }
}
