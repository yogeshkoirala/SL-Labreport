<?php

function compareLength($str1, $str2)
{
    return strlen($str1) == strlen($str2);
}

$str1 = "";
$str2 = "";
$result = "";

if (isset($_POST["check"])) {
    $str1 = $_POST["str1"];
    $str2 = $_POST["str2"];

    $result = compareLength($str1, $str2);
}

?>
<h2>Compare Length of Two String</h2>
<form method="post">
    Enter First String:
    <input type="text" name="str1" value="<?php echo $str1; ?>" required>

    <br><br>

    Enter Second String:
    <input type="text" name="str2" value="<?php echo $str2; ?>" required>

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