<?php

function triangleArea($base, $height)
{
    return 0.5 * $base * $height;
}

$base = "";
$height = "";
$result = "";

if (isset($_POST["calculate"])) {
    $base = $_POST["base"];
    $height = $_POST["height"];

    $result = "Area = " . triangleArea($base, $height);
}

?>

<h3>Area of Triangle</h3>

<form method="post">
    Enter Base:
    <input type="text" name="base" value="<?php echo $base; ?>" required>
    <br><br>

    Enter Height:
    <input type="text" name="height" value="<?php echo $height; ?>" required>
    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php echo $result; ?>
</form>
