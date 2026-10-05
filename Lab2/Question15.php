<?php

function calculateSum($num1, $num2)
{
    $sum = $num1 + $num2;

    if ($num1 == $num2) {
        return $sum * 3;
    }

    return $sum;
}

$num1 = "";
$num2 = "";
$result = "";

if (isset($_POST["calculate"])) {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];

    $result = calculateSum($num1, $num2);
}

?>

<h3>Calculate Sum of Two Integers</h3>

<form method="post">
    Enter First Integer:
    <input type="text" name="num1" value="<?php echo $num1; ?>" required>

    <br><br>

    Enter Second Integer:
    <input type="text" name="num2" value="<?php echo $num2; ?>" required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Result = $result";
    }
    ?>
</form>