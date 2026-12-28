<?php

declare(strict_types=1);

function handleAddStudent(StudentManager $manager): void
{
    $typeChoice = readLineInput('Loại SV (1. Chính quy | 2. Chất lượng cao): ') ?? '';
    assertValidStudentTypeChoice($typeChoice);

    $id = readLineInput('Mã SV: ') ?? '';
    $name = readLineInput('Họ tên: ') ?? '';
    $score = parseScore(readLineInput('Điểm: ') ?? '');

    $student = createStudent($typeChoice, $id, $name, $score);
    $manager->add($student);

    $fee = formatMoney($student->getTuitionFee());
    echo "Đã thêm {$student->getId()} - {$student->getName()} ({$student->getType()}, học phí {$fee})\n";
}

function handleFindStudent(StudentManager $manager): void
{
    $id = readLineInput('Nhập mã SV cần tìm: ') ?? '';
    $student = $manager->findById($id);

    showStudent($student);
}

function handleUpdateScore(StudentManager $manager): void
{
    $id = readLineInput('Nhập mã SV: ') ?? '';
    $newScore = parseScore(readLineInput('Điểm mới: ') ?? '');
    $student = $manager->updateScore($id, $newScore);

    echo "Đã cập nhật: {$student->getId()} - {$student->getName()} - {$student->getScore()} ({$student->getRank()})\n";
}

function handleShowSorted(StudentManager $manager): void
{
    $students = $manager->getAllSortedByScoreDesc();
    showStudents($students);
}

function handleShowStatistics(StudentManager $manager): void
{
    $stats = $manager->getStatistics();
    showStatistics($stats);
}
