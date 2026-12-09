<?php
    class Student{
        public function __construct(
            public string $id,
            public string $name,
            public int $age
        ){
            if($age<0){
                throw new InvalidArgumentException("Age cannot be negative");
            }
        }
    }

    $student = new Student("SV01", "Le", 21);
    echo "Sinh viên ".$student->name." có mã sinh viên".$student->id."và tuổi".$student->age;
    $student2 = new Student("SV02", "Nguyen", 22);
    echo "<br> sinh vien {$student2->name} có mã sinh viên {$student2->id} và tuổi {$student2->age}";
?>