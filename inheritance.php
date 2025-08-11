<?php
// Inheritance example
class inherit{
    public $num1,$num2;
    public function displaySum1(){
        $res= $this->num1 + $this->num2;
        return $res;
    }

}
class child extends inherit{
    public function displaySum2(){
        echo "The sum of num1 and num2 is: ";
        return parent::displaySum1();
    }
}

$childObj = new child();

$childObj->num1 = 10;
$childObj->num2 = 20;

echo $childObj->displaySum2();



// getting the name throughb inheritance
class inheritName{
    public $name;
    public function displayName(){
        return $this->name;
    }
}
class childName extends inheritName{
    public function displayChildName(){
        echo "<br>The name is: ";
        return parent::displayName();
    }
}
$childNameObj = new childName();
$childNameObj->name = "Usman Ahmed ";

echo $childNameObj->displayChildName();

?>