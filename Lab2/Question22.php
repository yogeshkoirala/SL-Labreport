<?php

function uppercaseLastThree($str)
{
    $length = strlen($str);

    if ($length < 3) {
        return strtoupper($str);
    }

    $firstPart = substr($str, 0, $length - 3);
    $lastPart = substr($str, -3);

    return $firstPart . strtoupper($lastPart);
}

$str = "";
$result = "";

if (isset($_POST["convert"])) {
    $str = $_POST["str"];

    $result = uppercaseLastThree($str);
}

?>

<h3>Convert Last Three Characters of a String to Uppercase</h3>

<form method="post">
    Enter a String:
    <input type="text" name="str" value="<?php echo $str; ?>" required>

    <br><br>

    <input type="submit" name="convert" value="Convert">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Result = $result";
    }
    ?>
</form>
