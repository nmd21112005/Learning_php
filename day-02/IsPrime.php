<?php

declare(strict_types=1);

function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }

    return true;
}

while (true) {
    echo "Nhap so nguyen n: ";
    $line = fgets(STDIN);
    if ($line === false) {
        exit(0);
    }

    $raw = trim($line);
    $n = filter_var($raw, FILTER_VALIDATE_INT);

    if ($n !== false) {
        break;
    }

    echo "Nhap sai! Vui long nhap mot so nguyen.\n";
}

echo isPrime($n) ? "{$n} la so nguyen to.\n" : "{$n} khong phai so nguyen to.\n";
