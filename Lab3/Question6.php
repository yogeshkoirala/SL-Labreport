<?php
class User {
    protected $name, $surname, $username;
    protected $is_admin = false;

    function __construct($name, $surname, $username) {
        $this->name = $name;
        $this->surname = $surname;
        $this->username = $username;
    }

    function isAdmin() {
        return $this->is_admin;
    }

    function fullName() {
        return $this->name . " " . $this->surname .
               ($this->is_admin ? " (admin)" : "");
    }
}

class Customer extends User {
    private $city, $state, $country;

    function __construct($name, $surname, $username) {
        parent::__construct($name, $surname, $username);
    }

    function setCity($city) { $this->city = $city; }
    function setState($state) { $this->state = $state; }
    function setCountry($country) { $this->country = $country; }

    function getCity() { return $this->city; }
    function getState() { return $this->state; }
    function getCountry() { return $this->country; }

    function location() {
        return "$this->city, $this->state, $this->country";
    }
}

class AdminUser extends User {
    function __construct($name, $surname, $username) {
        parent::__construct($name, $surname, $username);
        $this->is_admin = true;
    }
}

$user = new User("Ram", "Sharma", "ram01");

$customer = new Customer("Yogesh", "Koirala", "yogesh01");
$customer->setCity("Kathmandu");
$customer->setState("Bagmati");
$customer->setCountry("Nepal");

$admin = new AdminUser("Hari", "Adhikari", "hari01");

echo "<b>User</b><br>";
echo "Full Name: " . $user->fullName() . "<br>";
echo "Is Admin: " . ($user->isAdmin() ? "true" : "false") . "<br><br>";

echo "<b>Customer</b><br>";
echo "Full Name: " . $customer->fullName() . "<br>";
echo "Is Admin: " . ($customer->isAdmin() ? "true" : "false") . "<br>";
echo "Location: " . $customer->location() . "<br><br>";

echo "<b>Admin User</b><br>";
echo "Full Name: " . $admin->fullName() . "<br>";
echo "Is Admin: " . ($admin->isAdmin() ? "true" : "false");
?>