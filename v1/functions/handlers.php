<?php

declare(strict_types=1);

function handleAddStudent(array &$students): void
{
    $id = readLineInput('Mã SV: ') ?? '';
    $name = readLineInput('Họ tên: ') ?? '';
    $score = parseScore(readLineInput('Điểm: ') ?? '');

    $student = addStudent($students, $id, $name, $score);
    echo "Đã thêm {$student['id']} - {$student['name']}\n";
}

function handleFindStudent(array $students): void
{
    $id = readLineInput('Nhập mã SV cần tìm: ') ?? '';
    $student = findStudentById($students, $id);
    if ($student === null) {
        throw new RuntimeException("Không tìm thấy sinh viên có mã {$id}");
    }

    showStudent($student);
}

function handleUpdateScore(array &$students): void
{
    $id = readLineInput('Nhập mã SV: ') ?? '';
    $newScore = parseScore(readLineInput('Điểm mới: ') ?? '');
    $student = updateStudentScore($students, $id, $newScore);
    $rank = classifyScore((float) $student['score']);

    echo "Đã cập nhật: {$student['id']} - {$student['name']} - {$student['score']} ({$rank})\n";
}

function handleShowSorted(array $students): void
{
    $sorted = sortStudentsByScoreDesc($students);
    showStudents($sorted);
}

function handleShowStatistics(array $students): void
{
    $stats = getStatistics($students);
    showStatistics($stats);
}
