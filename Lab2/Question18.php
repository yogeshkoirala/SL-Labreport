<?php

function makeString($str)
{
    if (strlen($str) < 2) {
        return $str;
    }

    $front = substr($str, 0, 2);

    return $front . $front . $front . $front;
}

$str = "";
$result = "";

if (isset($_POST["calculate"])) {
    $str = $_POST["str"];

    $result = makeString($str);
}

?>

<h3>Repeat First Two Characters of a String</h3>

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
