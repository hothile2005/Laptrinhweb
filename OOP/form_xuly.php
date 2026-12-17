<?php
class Student
{
    public $name;
    public $age;

    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function showInfo()
    {
        echo "Sinh viên " . htmlspecialchars($this->name)
            . " và tuổi " . htmlspecialchars($this->age);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';

    $student1 = new Student($name, $age);
    $student1->showInfo();
} else {
    include 'form_giaodien.php';
}