<?php 
 
function carsNeeded($people) 
{ 
    return ceil($people / 5); 
} 
 
$people = ""; 
$result = ""; 
 
if (isset($_POST["calculate"])) { 
    $people = $_POST["people"]; 
 
    if (ctype_digit($people) && $people >= 0) { 
        $result = carsNeeded($people); 
    } 
} 
 
?> 
 
<h3>Calculate Number of Cars Needed</h3>

<form method="post"> 
    Enter Number of People: 
    <input type="text" name="people" value="<?php echo $people; ?>" required> 
 
    <br><br> 
 
    <input type="submit" name="calculate" value="Calculate"> 
 
    <br><br> 
 
    <?php 
    if ($result !== "") { 
        echo "Cars Needed = $result"; 
    } 
    ?> 
</form>
