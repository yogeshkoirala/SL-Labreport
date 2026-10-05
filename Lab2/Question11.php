<?php 

function calculateArea($base, $height, $shape) 
{ 
    if ($shape == "triangle") { 
        return 0.5 * $base * $height; 
    } elseif ($shape == "parallelogram") { 
        return $base * $height; 
    } 
} 

$base = ""; 
$height = ""; 
$shape = ""; 
$result = ""; 

if (isset($_POST["calculate"])) { 
    $base = $_POST["base"]; 
    $height = $_POST["height"]; 
    $shape = $_POST["shape"]; 

    $result = calculateArea($base, $height, $shape); 
} 

?> 

<h3>Calculate Area</h3> 

<form method="post"> 

    Enter Base: 
    <input type="text" name="base" value="<?php echo $base; ?>" required> 

    <br><br> 

    Enter Height: 
    <input type="text" name="height" value="<?php echo $height; ?>" required> 

    <br><br> 

    Select Shape:
    <select name="shape" required>
        <option value="">-- Select Shape --</option>
        <option value="triangle" <?php if ($shape == "triangle") echo "selected"; ?>>
            Triangle
        </option>
        <option value="parallelogram" <?php if ($shape == "parallelogram") echo "selected"; ?>>
            Parallelogram
        </option>
    </select>

    <br><br> 

    <input type="submit" name="calculate" value="Calculate"> 

    <br><br> 

    <?php 
    if ($result !== "") { 
        echo "Area = $result"; 
    } 
    ?> 

</form>