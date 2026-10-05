<?php

function sum($a, $b)
{
    return $a + $b;
}

$num1 = "";
$num2 = "";
$result = "";

if (isset($_POST["calculate"])) {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];

    $result = "Sum = " . sum($num1, $num2);
}

?>

<h3>Sum of Two Integers</h3>

<form method="post">
    Enter First Number:
    <input type="text" name="num1" value="<?php echo $num1; ?>" required>
    <br><br>

    Enter Second Number:
    <input type="text" name="num2" value="<?php echo $num2; ?>" required>
    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php echo $result; ?>
</form>
