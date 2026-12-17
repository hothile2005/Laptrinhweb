<?php
    class person{
        protected string $name;
        protected int $age;

        public function __construct(string $name, int $age){
            $this->name = $name;
            $this->age = $age;
        }

        public function showInfo():void{
            echo "Tên: {$this->name}, Tuổi: {$this->age}";
        }
    }

    class student extends person{
        private string $MaSV;
        
        public function __construct(string $name, int $age, string $MaSV){
            parent::__construct($name, $age);
            $this->MaSV = $MaSV;
        }

        public function showInfo():void{   // Ghi đè phương thức showInfo() của lớp cha
            parent::showInfo();
            echo ", Mã Sinh Viên: {$this->MaSV}";
        }
    }

    $student1 = new student("Nguyen Van A", 20, "SV001"); 
    $student1->showInfo();
    //nếu không có construct thì phải gọi biến và gán giá trị
    //k thấy construct có nghĩa là construct mặc định k có tham số.

?>