<?php

function getValue($array, $index)
{
    return $array[$index];
}

$arrayInput = "";
$index = "";
$result = "";

if (isset($_POST["find"])) {
    $arrayInput = $_POST["array"];
    $index = $_POST["index"];

    $array = explode(",", $arrayInput);
    $array = array_map("trim", $array);

    if (isset($array[$index])) {
        $result = getValue($array, $index);
    } else {
        $result = "Invalid index.";
    }
}

?>

<h3>Find Value at Given Index</h3>

<form method="post">
    Enter Array Values:
    <input type="text" name="array" value="<?php echo $arrayInput; ?>" required>

    <br><br>

    Enter Index:
    <input type="text" name="index" value="<?php echo $index; ?>" required>

    <br><br>

    <input type="submit" name="find" value="Find Value">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Value at Index $index = $result";
    }
    ?>
</form>
