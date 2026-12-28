<?php

declare(strict_types=1);

class StudentManager
{
    private StudentRepository $repository;

    public function __construct(StudentRepository $repository)
    {
        $this->repository = $repository;
    }

    public function add(Student $student): void
    {
        if ($this->repository->findById($student->getId()) !== null) {
            throw new DuplicateStudentIdException($student->getId());
        }

        $this->repository->save($student);
    }

    public function findById(string $id): Student
    {
        $student = $this->repository->findById($id);
        if ($student === null) {
            throw new StudentNotFoundException($id);
        }

        return $student;
    }

    public function updateScore(string $id, float $newScore): Student
    {
        $student = $this->findById($id);
        $student->updateScore($newScore);
        $this->repository->save($student);

        return $student;
    }

    /**
     * @return Student[]
     */
    public function getAll(): array
    {
        return $this->repository->findAll();
    }

    /**
     * @return Student[]
     */
    public function getAllSortedByScoreDesc(): array
    {
        $students = $this->getStudentsOrFail();

        usort($students, static fn(Student $a, Student $b): int => ($b->getScore() <=> $a->getScore()) ?: strcasecmp($a->getId(), $b->getId()));

        return $students;
    }

    public function getStatistics(): array
    {
        $students = $this->getStudentsOrFail();

        $total = count($students);
        $sum = 0.0;
        $max = $students[0]->getScore();
        $min = $students[0]->getScore();
        $totalTuition = 0;
        $ranks = ['Giỏi' => 0, 'Khá' => 0, 'Trung bình' => 0, 'Yếu' => 0];

        foreach ($students as $student) {
            $score = $student->getScore();
            $sum += $score;
            $max = max($max, $score);
            $min = min($min, $score);
            $ranks[$student->getRank()]++;
            $totalTuition += $student->getTuitionFee();
        }

        return [
            'total' => $total,
            'average' => round($sum / $total, 2),
            'max' => $max,
            'min' => $min,
            'ranks' => $ranks,
            'totalTuition' => $totalTuition,
        ];
    }

    /**
     * @return Student[]
     */
    private function getStudentsOrFail(): array
    {
        $students = $this->repository->findAll();
        if ($students === []) {
            throw new StudentException('Chưa có sinh viên nào');
        }

        return $students;
    }
}
