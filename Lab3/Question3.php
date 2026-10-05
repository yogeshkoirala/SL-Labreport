<?php
class Student {
    public $name, $surname, $country;
    private $tuition = 50000;
    protected $indexNumber = 101;

    public function getName() {
        return $this->name;
    }

    public function getSurname() {
        return $this->surname;
    }

    public function helloWorld() {
        return "Hello World";
    }

    protected function helloFamily() {
        return "Hello Family";
    }

    private function helloMe() {
        return "Hello me!";
    }

    private function getTuition() {
        echo "Tuition: $this->tuition<br>";
    }

    public function showPrivate() {
        $this->getTuition();
        echo $this->helloMe() . "<br>";
    }

    public function showFamily() {
        return $this->helloFamily();
    }
}

class PartTimeStudent extends Student {
    public function helloParent() {
        return $this->helloFamily();
    }
}

$student = new Student();
$student->name = "Yogesh";
$student->surname = "Koirala";
$student->country = "Nepal";

echo "<h3>Student Information</h3>";
echo "Name: " . $student->getName() . "<br>";
echo "Surname: " . $student->getSurname() . "<br>";
echo "Country: " . $student->country . "<br>";
echo $student->helloWorld() . "<br>";
echo $student->showFamily() . "<br>";
$student->showPrivate();

$partTime = new PartTimeStudent();
$partTime->name = "Ram";
$partTime->surname = "Sharma";
$partTime->country = "Nepal";

echo "<h3>Part-Time Student Information</h3>";
echo "Name: " . $partTime->getName() . "<br>";
echo "Surname: " . $partTime->getSurname() . "<br>";
echo "Country: " . $partTime->country . "<br>";
echo $partTime->helloWorld() . "<br>";
echo $partTime->helloParent() . "<br>";
$partTime->showPrivate();
?>