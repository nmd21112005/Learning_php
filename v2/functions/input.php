<?php

declare(strict_types=1);

function readLineInput(string $label): ?string
{
    echo $label;
    $line = fgets(STDIN);

    return $line === false ? null : trim($line);
}

function parseScore(string $raw): float
{
    $score = filter_var($raw, FILTER_VALIDATE_FLOAT);
    if ($score === false) {
        throw new InvalidArgumentException('Điểm phải là số');
    }

    return $score;
}
