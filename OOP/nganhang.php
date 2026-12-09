<?php
    class bankaccout{
        private $balance = 0;
        public function deposit(float $amount):void{
            if($amount <= 0){
                throw new Exception("Số tiền gửi phải lớn hơn 0");
            }
            $this->balance += $amount;
        }
        public function getbalance():float{
            return $this->balance;
        }
    }

    $bank = new bankaccout();
    $bank->deposit(500000);
    echo "số dư hiện tại: {$bank->getbalance()}";
?>