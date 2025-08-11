<?php
class Fruit {
  public $name;
  protected $color;
  private $weight;
    public function setWeight($weight) {
        $this->weight = $weight;
    }
}
class Apple extends Fruit {
  public function setColor($color) {
    $this->color = $color;
    echo "Color set to: " . $this->color . "<br>";
  }
  public function setWeight($weight) {
    parent::setWeight($weight);
    echo "Weight set to: " . $weight . "<br>";
  }

}
$apple = new Apple();
echo $apple->name = "Apple <br>";

$apple->setColor("Red");
$apple->setWeight(150);

?>