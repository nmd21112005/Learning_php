<?php

declare(strict_types=1);

class DuplicateStudentIdException extends StudentException
{
    public function __construct(string $id)
    {
        parent::__construct("Mã sinh viên {$id} đã tồn tại");
    }
}
