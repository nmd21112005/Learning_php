<?php

declare(strict_types=1);

class StudentNotFoundException extends StudentException
{
    public function __construct(string $id)
    {
        parent::__construct("Không tìm thấy sinh viên có mã {$id}");
    }
}
