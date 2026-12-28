<?php

declare(strict_types=1);

class HighQualityStudent extends Student
{
    public const TYPE = 'Chất lượng cao';
    public const TUITION_FEE = 25_000_000;

    public function getType(): string
    {
        return self::TYPE;
    }

    public function getTuitionFee(): int
    {
        return self::TUITION_FEE;
    }
}
