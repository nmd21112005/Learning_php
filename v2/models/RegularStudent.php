<?php

declare(strict_types=1);

class RegularStudent extends Student
{
    public const TYPE = 'Chính quy';
    public const TUITION_FEE = 10_000_000;

    public function getType(): string
    {
        return self::TYPE;
    }

    public function getTuitionFee(): int
    {
        return self::TUITION_FEE;
    }
}
