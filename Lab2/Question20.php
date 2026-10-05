<?php

function addFirstThree($str)
{
    $firstThree = substr($str, 0, 3);

    return $firstThree . $str . $firstThree;
}

$str = "";
$result = "";

if (isset($_POST["calculate"])) {
    $str = $_POST["str"];

    $result = addFirstThree($str);
}

?>

<h3>Add First Three Characters to Both Sides of a String</h3>

<form method="post">
    Enter a String:
    <input type="text" name="str" value="<?php echo $str; ?>" required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Result = $result";
    }
    ?>
</form>
