<?php

declare(strict_types=1);

function showMenu(): void
{
    echo "\n1. Thêm sinh viên\n";
    echo "2. Tìm theo mã\n";
    echo "3. Cập nhật điểm\n";
    echo "4. Danh sách sắp xếp theo điểm giảm dần\n";
    echo "5. Thống kê\n";
    echo "0. Thoát\n";
}

function showStudent(Student $student, int $index = 1): void
{
    $fee = formatMoney($student->getTuitionFee());
    echo "{$index}. {$student->getId()} - {$student->getName()} ({$student->getType()}) - {$student->getScore()} ({$student->getRank()}) - Học phí: {$fee}\n";
}

/**
 * @param Student[] $students
 */
function showStudents(array $students): void
{
    if ($students === []) {
        echo "Chưa có sinh viên nào\n";
        return;
    }

    foreach ($students as $i => $student) {
        showStudent($student, $i + 1);
    }
}

function formatMoney(int $amount): string
{
    return number_format($amount, 0, ',', '.') . ' đ';
}

function showStatistics(array $stats): void
{
    echo "Tổng SV: {$stats['total']} | Điểm TB: {$stats['average']} | Cao nhất: {$stats['max']} | Thấp nhất: {$stats['min']}\n";
    foreach ($stats['ranks'] as $rank => $count) {
        echo "  {$rank}: {$count}\n";
    }
    echo "Tổng học phí: " . formatMoney($stats['totalTuition']) . "\n";
}
