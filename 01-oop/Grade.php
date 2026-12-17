<?php

declare(strict_types=1);

final class Grade
{
    private Student $student;
    private Subject $subject;
    private int $value;

    public function __construct(Student $student, Subject $subject, int $value)
    {
        $this->student = $student;
        $this->subject = $subject;
        $this->setValue($value);
    }

    public function setValue(int $value): void
    {
        if ($value < 2 || $value > 5) {
            throw new InvalidArgumentException('Оценка должна быть от 2 до 5.');
        }

        $this->value = $value;
    }

    public function getStudent(): Student
    {
        return $this->student;
    }

    public function getSubject(): Subject
    {
        return $this->subject;
    }

    public function getValue(): int
    {
        return $this->value;
    }
}
