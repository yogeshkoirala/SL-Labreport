<?php

function ageInDays($age)
{
    return $age * 365;
}

$age = "";
$result = "";

if (isset($_POST["calculate"])) {
    $age = $_POST["age"];

    $result = ageInDays($age);
}

?>

<h3>Age in Days</h3>

<form method="post">
    Enter Age in Years:
    <input type="text" name="age" value="<?php echo $age; ?>" required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Age in Days = $result";
    }
    ?>
</form>
