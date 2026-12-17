<?php

declare(strict_types=1);

final class Student
{
    private string $name;
    private string $group;

    public function __construct(string $name, string $group)
    {
        $this->name = $name;
        $this->group = $group;
    }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->group . ')';
    }
}
