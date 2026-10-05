<?php

function addIf($str)
{
    if (substr($str, 0, 2) == "if") {
        return $str;
    }

    return "if " . $str;
}

$str = "";
$result = "";

if (isset($_POST["check"])) {
    $str = $_POST["str"];

    $result = addIf($str);
}

?>

<h3>Add "if" at the Beginning of a String</h3>

<form method="post">
    Enter a String:
    <input type="text" name="str" value="<?php echo $str; ?>" required>

    <br><br>

    <input type="submit" name="check" value="Check">

    <br><br>

    <?php
    if ($result !== "") {
        echo "Result = $result";
    }
    ?>
</form>
