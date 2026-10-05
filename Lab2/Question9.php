<?php

function divisibleByFive($number)
{
    return $number % 5 == 0;
}

$number = "";
$result = "";

if (isset($_POST["check"])) {
    $number = $_POST["number"];

    if (filter_var($number, FILTER_VALIDATE_INT) !== false) {
        $result = divisibleByFive($number);
    }
}

?>

<h2>Check Divisibility by 5</h2>

<form method="post">
    Enter an Integer:
    <input type="text" name="number" value="<?php echo $number; ?>" required>

    <br><br>

    <input type="submit" name="check" value="Check">

    <br><br>

    <?php
    if ($result !== "") {
        if ($result) {
            echo "Result = true";
        } else {
            echo "Result = false";
        }
    }
    ?>
</form>