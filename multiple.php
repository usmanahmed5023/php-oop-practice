<?php
trait GrandparentSideProperty {
    public $a,$b;
    public function displaySum() {
        $res = $this->a + $this->b;
        echo "The sum of a and b is: " . $res . "<br>";
    }
    public function displayMessage() {
        echo "This is a message from the parentSideProperty trait.<br>";
    }
}
trait GrandmotherSideProperty {

    public $c, $d;
    public function displayProduct() {
        $res = $this->c * $this->d;
        echo "The product of c and d is: " . $res . "<br>";
    }
    
}

class Parentclass {
   
} 
class child extends Parentclass {
    use GrandparentSideProperty, GrandmotherSideProperty;

    public function displayParentMessage() {
        echo "This is a message from the Parentclass.<br>";
    }
    public function displayChildMessage() {
        echo "This is a message from the child class.<br>";
    }
}
$childObj = new child();
$childObj->a = 10;
$childObj->b = 20;
$childObj->c = 5;

$childObj->d = 4;
$childObj->displayMessage();
$childObj->displaySum();
$childObj->displayProduct();
$childObj->displayParentMessage();
$childObj->displayChildMessage();
?>
