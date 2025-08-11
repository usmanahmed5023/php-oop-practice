<?php

 Class MathQuestion{
    public $a, $b, $c;
    public function displaySumTwo($a, $b) {
        $res = $a + $b;
        echo "The sum of a and b is: " . $res . "<br>";
    }
    public function displaySumThree($a, $b, $c) {
        $res = $a + $b + $c;
        echo "The sum of a, b, and c is: " . $res . "<br>";
    }
    public function displayMessage() {
        echo "This is a message from the MathQuestion class.<br>";
    }
 }
    Class MathQuestionChild extends MathQuestion {
       
        public function displayMessage() {
            echo "This is a message from the MathQuestionChild class.<br>";
        }
    }
$math= new MathQuestion();
$math1= new MathQuestionChild();
$math->displaySumTwo(5, 45);
$math1->displayMessage();
$math->displayMessage(); 
$math->displaySumThree(5, 10, 15);
?>