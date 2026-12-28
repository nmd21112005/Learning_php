<?php

declare(strict_types=1);

interface StudentRepository
{
    public function save(Student $student): void;

    public function findById(string $id): ?Student;

    /**
     * @return Student[]
     */
    public function findAll(): array;
}
