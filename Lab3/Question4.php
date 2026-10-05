<?php
class Product {
    private $description, $quantity, $price;

    function __construct($description, $quantity, $price) {
        if (!is_string($description))
            echo "Description must be a string.<br>";
        if (!is_numeric($quantity))
            echo "Quantity must be a number.<br>";
        if (!is_numeric($price))
            echo "Price must be a number.<br>";

        $this->description = $description;
        $this->quantity = $quantity;
        $this->price = $price;
    }

    function setDescription($description) { $this->description = $description; }
    function setQuantity($quantity) { $this->quantity = $quantity; }
    function setPrice($price) { $this->price = $price; }

    function getDescription() { return $this->description; }
    function getQuantity() { return $this->quantity; }
    function getPrice() { return $this->price; }

    function calculatePrice() {
        return $this->quantity * $this->price;
    }
}

$product = new Product("Laptop", 2, 50000);

echo "Description: " . $product->getDescription() . "<br>";
echo "Quantity: " . $product->getQuantity() . "<br>";
echo "Price: " . $product->getPrice() . "<br>";
echo "Total Price: " . $product->calculatePrice();
?>