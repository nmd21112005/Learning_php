<?php

declare(strict_types=1);

function nhapSo(string $notification, float $min, float $max): float
{
    while (true) {
        echo $notification;
        $raw = trim((string) fgets(STDIN));
        $num = filter_var($raw, FILTER_VALIDATE_FLOAT);

        if ($num !== false && $num >= $min && $num <= $max) {
            return round($num, 2);
        }

        echo "Nhap sai! Vui long nhap so tu {$min} den {$max}.\n";
    }
}

function tinhBmi(float $w, float $h): float
{
    return round($w / ($h ** 2), 2);
}

function phanLoaiBmi(float $bmi): string
{
    if ($bmi < 18.5) {
        return 'Thieu can';
    }
    if ($bmi < 25) {
        return 'Binh thuong';
    }
    if ($bmi < 30) {
        return 'Thua can';
    }

    return 'Beo phi';
}
    
$w = nhapSo("Nhap can nang (kg, 1 - 500): ", 1, 500);
$h = nhapSo("Nhap chieu cao (m, 0.5 - 3): ", 0.5, 3);

$bmi = tinhBmi($w, $h);
echo "BMI cua ban: " . number_format($bmi, 2) . " - " . phanLoaiBmi($bmi) . "\n";
