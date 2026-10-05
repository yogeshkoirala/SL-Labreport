<?php

function findIndex($array, $string)
{
    foreach ($array as $index => $value) {
        if ($value == $string) {
            return $index;
        }
    }

    return -1;
}

$arrayInput = "";
$string = "";
$result = "";

if (isset($_POST["search"])) {
    $arrayInput = $_POST["array"];
    $string = $_POST["string"];

    $array = explode(",", $arrayInput);
    $array = array_map("trim", $array);

    $result = findIndex($array, $string);
}

?>

<h3>Find Index of a String in an Array</h3>

<form method="post">
    Enter Array Values:
    <input type="text" name="array" value="<?php echo $arrayInput; ?>" required>

    <br><br>

    Enter String:
    <input type="text" name="string" value="<?php echo $string; ?>" required>

    <br><br>

    <input type="submit" name="search" value="Search">

    <br><br>

    <?php
    if ($result !== "") {
        if ($result == -1) {
            echo "String not found in the array.";
        } else {
            echo "Index of String = $result";
        }
    }
    ?>
</form>