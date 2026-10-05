<?php 
 
$name = "Yogesh"; 
$age = 21; 
$salary = 25000.50; 
$isStudent = true; 
$address = "Jhapa, Nepal"; 
$subjects = array("PHP", "DBMS", "OS", "Math"); 

echo "<h1>PHP Variables and Data Types</h1>";
 
echo "Name: $name<br>"; 
echo "Age: $age<br>"; 
echo "Salary: $salary<br>"; 
echo "Student: $isStudent<br>"; 
echo "Address: $address<br>"; 
 
echo "<br>"; 
 
print "Name: $name<br>"; 
print "Age: $age<br>"; 
print "Salary: $salary<br>"; 
print "Address: $address<br>"; 
 
echo "<br>Array using print_r:<br>"; 
print_r($subjects); 
 
echo "<br><br>Array using var_dump:<br>"; 
var_dump($subjects); 
 
echo "<br><br>Data Type Checking:<br>"; 
 
var_dump($name); 
var_dump($age); 
var_dump($salary);
echo "<br>"; 
var_dump($isStudent); 
var_dump($subjects); 
 
?>

