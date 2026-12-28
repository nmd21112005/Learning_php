<?php

declare(strict_types=1);

// Exceptions
require_once __DIR__ . '/exceptions/StudentException.php';
require_once __DIR__ . '/exceptions/DuplicateStudentIdException.php';
require_once __DIR__ . '/exceptions/StudentNotFoundException.php';
require_once __DIR__ . '/exceptions/InvalidScoreException.php';

// Models
require_once __DIR__ . '/models/Student.php';
require_once __DIR__ . '/models/RegularStudent.php';
require_once __DIR__ . '/models/HighQualityStudent.php';

// Repositories
require_once __DIR__ . '/repositories/StudentRepository.php';
require_once __DIR__ . '/repositories/ArrayStudentRepository.php';
require_once __DIR__ . '/repositories/JsonStudentRepository.php';

// Services
require_once __DIR__ . '/services/StudentManager.php';

// Functions
require_once __DIR__ . '/functions/input.php';
require_once __DIR__ . '/functions/student_factory.php';
require_once __DIR__ . '/functions/display.php';
require_once __DIR__ . '/functions/handlers.php';

function dispatchMenuChoice(string $choice, StudentManager $manager): bool
{
    switch ($choice) {
        case '0':
            echo "Tạm biệt!\n";
            return false;
        case '1':
            handleAddStudent($manager);
            break;
        case '2':
            handleFindStudent($manager);
            break;
        case '3':
            handleUpdateScore($manager);
            break;
        case '4':
            handleShowSorted($manager);
            break;
        case '5':
            handleShowStatistics($manager);
            break;
        default:
            echo "Chọn sai, thử lại\n";
    }

    return true;
}

// $repository = new ArrayStudentRepository();
$repository = new JsonStudentRepository(__DIR__ . '/data/students.json');
$manager = new StudentManager($repository);

while (true) {
    showMenu();
    $choice = readLineInput('Chọn: ');
    if ($choice === null) {
        break;
    }

    try {
        if (!dispatchMenuChoice($choice, $manager)) {
            break;
        }
    } catch (StudentException | InvalidArgumentException $e) {
        echo "Lỗi: " . $e->getMessage() . "\n";
    }
}
