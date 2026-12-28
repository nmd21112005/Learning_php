<?php

declare(strict_types=1);

function assertValidStudentTypeChoice(string $typeChoice): void
{
    if ($typeChoice !== '1' && $typeChoice !== '2') {
        throw new InvalidArgumentException('Loại sinh viên chỉ chọn 1 (Chính quy) hoặc 2 (Chất lượng cao)');
    }
}

function createStudent(string $typeChoice, string $id, string $name, float $score): Student
{
    assertValidStudentTypeChoice($typeChoice);

    return match ($typeChoice) {
        '1' => new RegularStudent($id, $name, $score),
        '2' => new HighQualityStudent($id, $name, $score),
    };
}
