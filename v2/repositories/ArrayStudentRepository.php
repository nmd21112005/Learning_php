<?php

declare(strict_types=1);

class ArrayStudentRepository implements StudentRepository
{
    /** @var array<string, Student> */
    private array $students = [];

    public function save(Student $student): void
    {
        $this->students[$this->normalizeId($student->getId())] = $student;
    }

    public function findById(string $id): ?Student
    {
        return $this->students[$this->normalizeId($id)] ?? null;
    }

    /**
     * @return Student[]
     */
    public function findAll(): array
    {
        return array_values($this->students);
    }

    private function normalizeId(string $id): string
    {
        return strtolower(trim($id));
    }
}
