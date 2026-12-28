<?php

declare(strict_types=1);

class JsonStudentRepository implements StudentRepository
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    public function save(Student $student): void
    {
        $students = $this->loadAll();
        $students[$this->normalizeId($student->getId())] = $student;

        $this->writeAll($students);
    }

    public function findById(string $id): ?Student
    {
        $students = $this->loadAll();

        return $students[$this->normalizeId($id)] ?? null;
    }

    /**
     * @return Student[]
     */
    public function findAll(): array
    {
        return array_values($this->loadAll());
    }

    /**
     * @return array<string, Student>
     */
    private function loadAll(): array
    {
        $rows = $this->decodeRows();
        $students = [];

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $student = $this->fromArray($row);
            $students[$this->normalizeId($student->getId())] = $student;
        }

        return $students;
    }

    private function decodeRows(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $content = file_get_contents($this->filePath);
        if ($content === false) {
            throw new StudentException("Không thể đọc file dữ liệu: {$this->filePath}");
        }

        $content = trim($content);
        if ($content === '') {
            return [];
        }

        try {
            $rows = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new StudentException('File dữ liệu JSON không hợp lệ: ' . $e->getMessage());
        }

        if (!is_array($rows)) {
            throw new StudentException('Cấu trúc file dữ liệu JSON không hợp lệ');
        }

        return $rows;
    }

    /**
     * @param array<string, Student> $students
     */
    private function writeAll(array $students): void
    {
        $this->ensureDirectoryExists();
        $rows = array_map([$this, 'toArray'], array_values($students));

        try {
            $json = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new StudentException('Không thể mã hóa JSON: ' . $e->getMessage());
        }

        if (file_put_contents($this->filePath, $json . "\n", LOCK_EX) === false) {
            throw new StudentException("Không thể ghi file dữ liệu: {$this->filePath}");
        }
    }

    private function ensureDirectoryExists(): void
    {
        $dir = dirname($this->filePath);
        if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
            throw new StudentException("Không thể tạo thư mục lưu dữ liệu: {$dir}");
        }
    }

    private function toArray(Student $student): array
    {
        return [
            'id' => $student->getId(),
            'name' => $student->getName(),
            'score' => $student->getScore(),
            'type' => $student->getType(),
        ];
    }

    private function fromArray(array $row): Student
    {
        $id = (string) ($row['id'] ?? '');
        $name = (string) ($row['name'] ?? '');
        $score = (float) ($row['score'] ?? -1);
        $type = (string) ($row['type'] ?? '');

        return match ($type) {
            RegularStudent::TYPE => new RegularStudent($id, $name, $score),
            HighQualityStudent::TYPE => new HighQualityStudent($id, $name, $score),
            default => throw new StudentException("Loại sinh viên không hợp lệ trong file JSON: {$type}"),
        };
    }

    private function normalizeId(string $id): string
    {
        return strtolower(trim($id));
    }
}
