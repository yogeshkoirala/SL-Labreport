<?php

function calculateDifference($n)
{
    $difference = abs($n - 51);

    if ($n > 51) {
        return $difference * 3;
    }

    return $difference;
}

$n = "";
$result = "";

if (isset($_POST["calculate"])) {
    $n = $_POST["n"];

    if (filter_var($n, FILTER_VALIDATE_INT) !== false) {
        $result = calculateDifference($n);
    }
}

?>

<h3>Calculate Difference from 51</h3>

<form method="post">
    Enter Value of n:
    <input type="text" name="n" value="<?php echo $n; ?>" required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Result = $result";
    }
    ?>
</form>
