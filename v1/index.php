<?php

declare(strict_types=1);

require_once __DIR__ . '/functions/input.php';
require_once __DIR__ . '/functions/student_service.php';
require_once __DIR__ . '/functions/display.php';
require_once __DIR__ . '/functions/handlers.php';

function dispatchMenuChoice(string $choice, array &$students): bool
{
    switch ($choice) {
        case '0':
            echo "Tạm biệt!\n";
            return false;
        case '1':
            handleAddStudent($students);
            break;
        case '2':
            handleFindStudent($students);
            break;
        case '3':
            handleUpdateScore($students);
            break;
        case '4':
            handleShowSorted($students);
            break;
        case '5':
            handleShowStatistics($students);
            break;
        default:
            echo "Chọn sai, thử lại\n";
    }

    return true;
}

$students = [];

while (true) {
    showMenu();
    $choice = readLineInput('Chọn: ');
    if ($choice === null) {
        break;
    }

    try {
        if (!dispatchMenuChoice($choice, $students)) {
            break;
        }
    } catch (InvalidArgumentException | RuntimeException $e) {
        echo "Lỗi: " . $e->getMessage() . "\n";
    }
}
