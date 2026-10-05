<?php

function stringLength($str)
{
    if ($str == "") {
        return 0;
    }

    return 1 + stringLength(substr($str, 1));
}

$str = "";
$result = "";

if (isset($_POST["calculate"])) {
    $str = $_POST["str"];
    $result = stringLength($str);
}

?>

<h3>Find String Length</h3>

<form method="post">
    Enter a String:
    <input type="text" name="str" value="<?php echo $str; ?>" required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Length of String = $result";
    }
    ?>
</form>
