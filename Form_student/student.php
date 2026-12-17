<?php
class Student{
    public string $name;
    public int $age;

    public function __construct(string $name, int $age){
        $this->name = $name;
        $this->age = $age;

    }

    public function showInfo(): void{
        echo "<h5 class='text-primary'>Thong tin sinh vien</h5>";
        echo "<p>Ten: {$this->name}</p>";
        echo "<p>Tuoi: {$this->age}</p>";
    }
}
?>