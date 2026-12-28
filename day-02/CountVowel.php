<?php

declare(strict_types=1);

function countVowels(string $text): int
{
    $text = strtolower($text);
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $count = 0;
    $len = strlen($text);

    for ($i = 0; $i < $len; $i++) {
        if (in_array($text[$i], $vowels, true)) {
            $count++;
        }
    }

    return $count;
}

echo "Nhap chuoi: ";
$input = trim((string) fgets(STDIN));

echo "So nguyen am trong chuoi: " . countVowels($input) . "\n";
