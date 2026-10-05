<?php 
 
function addLastChar($str) 
{ 
    $lastChar = substr($str, -1); 
 
    return $lastChar . $str . $lastChar; 
} 
 
$str = ""; 
$result = ""; 
 
if (isset($_POST["calculate"])) { 
    $str = $_POST["str"]; 
 
    $result = addLastChar($str); 
} 
 
?> 
 
<h3>Add Last Character to Both Sides of a String</h3> 
 
<form method="post"> 
    Enter a String: 
    <input type="text" name="str" value="<?php echo $str; ?>" required> 
 
    <br><br> 
 
    <input type="submit" name="calculate" value="Calculate"> 
 
    <br><br> 
 
    <?php 
    if ($result !== "") { 
        echo "Result = $result"; 
    } 
    ?> 
</form>