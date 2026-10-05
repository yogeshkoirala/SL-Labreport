<?php

define("PI", 3.14159);

$area = "";

if (isset($_POST["calculate"])) {
    $radius = $_POST["radius"];
    $area = PI * $radius * $radius;
}

?>

<h2>Area of Circle</h2>

<form method="post">
    Enter Radius:
    <input type="number" name="radius" step="any" required>
    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php
    if ($area != "") {
        echo "Area of Circle = $area";
    }
    ?>
</form>