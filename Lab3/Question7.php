<?php

// Interface
interface Shape
{
    public function calculateArea();
}


// Circle class
class Circle implements Shape
{
    public $radius;

    // Constructor
    public function __construct($radius)
    {
        $this->radius = $radius;
    }

    // Calculate circle area
    public function calculateArea()
    {
        return pi() * $this->radius * $this->radius;
    }
}


// Square class
class Square implements Shape
{
    public $side;

    // Constructor
    public function __construct($side)
    {
        $this->side = $side;
    }

    // Calculate square area
    public function calculateArea()
    {
        return $this->side * $this->side;
    }
}


// Create objects
$circle = new Circle(5);
$square = new Square(4);


// Display results
echo "<b>Circle</b><br>";
echo "Radius: " . $circle->radius . "<br>";
echo "Area: " . $circle->calculateArea() . "<br>";

echo "<b>Square</b><br>";
echo "Side: " . $square->side . "<br>";
echo "Area: " . $square->calculateArea() . "<br>";

?>
