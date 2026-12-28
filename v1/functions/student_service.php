<?php

declare(strict_types=1);

function normalizeStudentId(string $id): string
{
    return strtolower(trim($id));
}

function validateScore(float $score): float
{
    if ($score < 0.0 || $score > 10.0) {
        throw new InvalidArgumentException("Điểm {$score} không hợp lệ (phải từ 0 đến 10)");
    }

    return round($score, 2);
}

function classifyScore(float $score): string
{
    return match (true) {
        $score >= 8.0 => 'Giỏi',
        $score >= 6.5 => 'Khá',
        $score >= 5.0 => 'Trung bình',
        default => 'Yếu',
    };
}

function ensureNotEmpty(array $students): void
{
    if ($students === []) {
        throw new RuntimeException('Chưa có sinh viên nào');
    }
}

function findStudentById(array $students, string $id): ?array
{
    return $students[normalizeStudentId($id)] ?? null;
}

function addStudent(array &$students, string $id, string $name, float $score): array
{
    $id = trim($id);
    $name = trim($name);

    if ($id === '') {
        throw new InvalidArgumentException('Mã sinh viên không được trống');
    }
    if ($name === '') {
        throw new InvalidArgumentException('Tên sinh viên không được trống');
    }

    $validScore = validateScore($score);
    $key = normalizeStudentId($id);

    if (isset($students[$key])) {
        throw new RuntimeException("Mã sinh viên {$id} đã tồn tại");
    }

    $student = [
        'id' => $id,
        'name' => $name,
        'score' => $validScore,
    ];
    $students[$key] = $student;

    return $student;
}

function updateStudentScore(array &$students, string $id, float $newScore): array
{
    $key = normalizeStudentId($id);
    if (!isset($students[$key])) {
        throw new RuntimeException("Không tìm thấy sinh viên có mã {$id}");
    }

    $students[$key]['score'] = validateScore($newScore);

    return $students[$key];
}

function sortStudentsByScoreDesc(array $students): array
{
    ensureNotEmpty($students);
    $list = array_values($students);

    usort($list, static fn(array $a, array $b): int => ($b['score'] <=> $a['score']) ?: strcasecmp((string) $a['id'], (string) $b['id']));

    return $list;
}

function getStatistics(array $students): array
{
    ensureNotEmpty($students);
    $list = array_values($students);

    $total = count($list);
    $sum = 0.0;
    $max = (float) $list[0]['score'];
    $min = (float) $list[0]['score'];
    $ranks = ['Giỏi' => 0, 'Khá' => 0, 'Trung bình' => 0, 'Yếu' => 0];

    foreach ($list as $student) {
        $score = (float) $student['score'];
        $sum += $score;
        $max = max($max, $score);
        $min = min($min, $score);
        $ranks[classifyScore($score)]++;
    }

    return [
        'total' => $total,
        'average' => round($sum / $total, 2),
        'max' => $max,
        'min' => $min,
        'ranks' => $ranks,
    ];
}
