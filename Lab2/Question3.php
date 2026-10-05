<?php

function minutesToSeconds($minutes)
{
    return $minutes * 60;
}

$result = "";

if (isset($_POST["convert"])) {
    $minutes = $_POST["minutes"];
    $seconds = minutesToSeconds($minutes);
    $result = "Seconds = $seconds";
}

?>

<form method="post">

    <h2>Minutes to Seconds Conversion</h2>

    Enter Minutes:
    <input type="number" name="minutes" required>
    <br><br>

    <input type="submit" name="convert" value="Convert">

    <br><br>

    <?php
    echo $result;
    ?>

</form>
