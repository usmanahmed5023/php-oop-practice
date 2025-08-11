<?php
// Multiple traits example
class Grandparent{
    public $a, $b;
    public function displaySum() {
        $res = $this->a + $this->b;
        echo "The sum of a and b is: " . $res . "<br>";
    }
    public function displayMessage() {
        echo "This is a message from the Grandparent class.<br>";
    }

}
class Parentclass extends Grandparent {
    public $c, $d;
    public function displayProduct() {
        $res = $this->c * $this->d;
        echo "The product of c and d is: " . $res . "<br>";
    }
    public function displayMessage() {
        parent::displayMessage(); // Call the Grandparent's message
        echo "This is a message from the ParentClass.<br>";
    }
}
class Child extends Parentclass {
       
    public function displayChildMessage() {
        echo "This is a message from the Child class.<br>";
    }
}
$childObj = new Child();
$childObj->a = 10;
$childObj->b = 20;
$childObj->c = 5;
$childObj->d = 4;
$childObj->displaySum();
$childObj->displayProduct();
$childObj->displayMessage();
$childObj->displayChildMessage();
?>