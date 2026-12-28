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

function formatStudentLine(array $student, int $index = 1): string
{
    $rank = classifyScore((float) $student['score']);

    return "{$index}. {$student['id']} - {$student['name']} - {$student['score']} ({$rank})";
}

function showStudent(array $student, int $index = 1): void
{
    echo formatStudentLine($student, $index) . "\n";
}

function showStudents(array $students): void
{
    if ($students === []) {
        echo "Chưa có sinh viên nào\n";
        return;
    }

    $list = array_values($students);
    $rows = array_map(static fn(array $student, int $i): string => formatStudentLine($student, $i + 1),$list,array_keys($list));

    echo implode("\n", $rows) . "\n";
}

function showStatistics(array $stats): void
{
    echo "Tổng SV: {$stats['total']} | Điểm TB: {$stats['average']} | Cao nhất: {$stats['max']} | Thấp nhất: {$stats['min']}\n";
    foreach ($stats['ranks'] as $rank => $count) {
        echo "  {$rank}: {$count}\n";
    }
}
