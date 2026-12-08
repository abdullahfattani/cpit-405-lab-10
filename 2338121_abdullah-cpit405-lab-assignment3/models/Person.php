<?php
// Student: Abdullah Alfattani | Student ID: 2338121

class Person {
    protected string $name;
    public function __construct(string $name) { $this->name = $name; }
    public function speak(): string { return 'Hello, my name is ' . $this->name . '.'; }
    public function getName(): string { return $this->name; }
}
class Professor extends Person {
    public float $salary;
    public function __construct(string $name, float $salary) { parent::__construct($name); $this->salary = $salary; }
    public function Teach(): string { return $this->getName() . ' teaches Internet Applications.'; }
}
