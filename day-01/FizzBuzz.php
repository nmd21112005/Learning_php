<?php

declare(strict_types=1);

function fizzBuzz(int $n): string
{
    $ans = '';

    if ($n % 3 === 0) {
        $ans .= 'Fizz';
    }
    if ($n % 5 === 0) {
        $ans .= 'Buzz';
    }

    return $ans;
}

while (true) {
    echo "Nhap n (1 - 1000): ";
    $raw = trim((string) fgets(STDIN));
    $n = filter_var($raw, FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 1,
            'max_range' => 1000,
        ],
    ]);

    if ($n !== false) {
        break;
    }

    echo "Nhap sai roi, thu lai nhe!\n";
}

for ($i = 1; $i <= $n; $i++) {
    $label = fizzBuzz($i);
    echo $label !== '' ? "{$i} - {$label}\n" : "{$i}\n";
}