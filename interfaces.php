<?php
//Interfaces example
interface showRoom {
    // Method to display the common functionality like car price, name, model color
    public function displayCarDetails();


}
// Class implementing the interface
class Car implements showRoom {

    public function displayCarDetails() {
        echo "Car Name: Toyota<br>";
        echo "Model: Camry<br>";
        echo "Price: Rs. 30,00,000<br>";
    }
} 
class Bike implements showRoom {

    public function displayCarDetails() {
        echo "Bike Name: Yamaha<br>";
        echo "Model: YBR<br>";
        echo "Price: Rs. 1,50,000<br>";
    }
}   


$car = new Car();
$bike = new Bike();

$car->displayCarDetails();
$bike->displayCarDetails();
?>