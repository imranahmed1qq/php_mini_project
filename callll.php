<?php
class caller
{
    public function __construct($a,$b,$cal)
    {
        $this->num1 =$a;
        $this->num2 =$b;
        $this->calc =$cal;
    }
    public function calculate()
    {
        echo "$this->calc result is:" ;
        switch($this->calc){
            case 'add':
                $result = $this->num1+$this->num2;
                break;
            case 'sub':
                $result = $this->num1-$this->num2;
                break;
            case 'mul':
                $result = $this->num1*$this->num2;
                break;
            case 'div':
                $result = $this->num1/$this->num2;
                break;
        }
        return $result;
    }
}