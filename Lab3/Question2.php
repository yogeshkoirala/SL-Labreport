<?php
class Bicycle {
    public $brand, $model, $year, $description = "Used bicycle", $weight;

    function getInfo() {
        return "$this->brand $this->model ($this->year)";
    }

    function getWeight($kg = false) {
        return $kg ? $this->weight / 1000 : $this->weight;
    }

    function setWeight($weight) {
        $this->weight = $weight;
    }
}

$bike1 = new Bicycle();
$bike1->brand = "Giant";
$bike1->model = "Escape 3";
$bike1->year = 2022;
$bike1->description = "Mountain bicycle";
$bike1->setWeight(12000);

$bike2 = new Bicycle();
$bike2->brand = "Trek";
$bike2->model = "Marlin 5";
$bike2->year = 2023;
$bike2->description = "Used bicycle";
$bike2->setWeight(14000);

echo "<h3>Bicycle 1</h3>";
echo "Information: " . $bike1->getInfo() . "<br>";
echo "Description: $bike1->description<br>";
echo "Weight in kg: " . $bike1->getWeight(true) . " kg<br>";
echo "Weight in grams: " . $bike1->getWeight() . " g<br>";

echo "<h3>Bicycle 2</h3>";
echo "Information: " . $bike2->getInfo() . "<br>";
echo "Description: $bike2->description<br>";
echo "Weight in kg: " . $bike2->getWeight(true) . " kg<br>";
echo "Weight in grams: " . $bike2->getWeight() . " g";
?>