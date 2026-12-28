<?php

declare(strict_types=1);

function reverseString(string $text): string
{
    $chars = mb_str_split($text);
    $result = '';

    for ($i = count($chars) - 1; $i >= 0; $i--) {
        $result .= $chars[$i];
    }

    return $result;
}

echo "Nhap chuoi can dao nguoc: ";
$input = trim((string) fgets(STDIN));

echo "Chuoi sau khi dao nguoc: " . reverseString($input) . "\n";
