<?php

function findLargest($num1, $num2, $num3)
{
    if ($num1 >= $num2 && $num1 >= $num3) {
        return $num1;
    } elseif ($num2 >= $num1 && $num2 >= $num3) {
        return $num2;
    } else {
        return $num3;
    }
}

$num1 = "";
$num2 = "";
$num3 = "";
$result = "";

if (isset($_POST["check"])) {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $num3 = $_POST["num3"];

    $result = findLargest($num1, $num2, $num3);
}

?>

<h3>Find the Largest of Three Integers</h3>

<form method="post">
    Enter First Integer:
    <input type="text" name="num1" value="<?php echo $num1; ?>" required>

    <br><br>

    Enter Second Integer:
    <input type="text" name="num2" value="<?php echo $num2; ?>" required>

    <br><br>

    Enter Third Integer:
    <input type="text" name="num3" value="<?php echo $num3; ?>" required>

    <br><br>

    <input type="submit" name="check" value="Check">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Largest Number = $result";
    }
    ?>
</form>
