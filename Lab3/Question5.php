<?php
interface HasInfo {
    public function getInfo();
}

class Address implements HasInfo {
    public $street, $number, $city;

    function __construct($street, $number, $city) {
        $this->street = $street;
        $this->number = $number;
        $this->city = $city;
    }

    function getInfo() {
        return "Address: street $this->street, number $this->number, city $this->city";
    }
}

class Phone implements HasInfo {
    public $prefix, $number;

    function __construct($prefix, $number) {
        $this->prefix = $prefix;
        $this->number = $number;
    }

    function getInfo() {
        return "Number: $this->prefix / $this->number";
    }
}

class User implements HasInfo {
    public $name, $surname;
    private $address, $phone;

    function __construct($name, $surname, $address, $phone) {
        $this->name = $name;
        $this->surname = $surname;
        $this->address = $address;
        $this->phone = $phone;
    }

    function getInfo() {
        return "User: $this->name $this->surname<br>" .
               $this->address->getInfo() . "<br>" .
               $this->phone->getInfo();
    }
}

$address = new Address("Main Street", 25, "Jhapa");
$phone = new Phone("977", "9812345678");
$user = new User("Yogesh", "Koirala", $address, $phone);

echo $user->getInfo();
?>