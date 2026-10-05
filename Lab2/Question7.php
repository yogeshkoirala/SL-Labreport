<?php

function calculatePoints($wins, $draws, $losses)
{
    return ($wins * 3) + ($draws * 1) + ($losses * 0);
}

$wins = "";
$draws = "";
$losses = "";
$games = "";
$points = "";
$error = "";

if (isset($_POST["calculate"])) {
    $wins = $_POST["wins"];
    $draws = $_POST["draws"];
    $losses = $_POST["losses"];

    if ($wins === "" || $draws === "" || $losses === "") {
        $error = "Please enter all values.";
    } elseif (!ctype_digit($wins) || !ctype_digit($draws) || !ctype_digit($losses)) {
        $error = "Please enter valid non-negative numbers.";
    } else {
        $games = $wins + $draws + $losses;
        $points = calculatePoints($wins, $draws, $losses);
    }
}

?>

<h2>Football Team Points</h2>

<form method="post">
    Number of Wins:
    <input type="text" name="wins" value="<?php echo $wins; ?>" required>

    <br><br>

    Number of Draws:
    <input type="text" name="draws" value="<?php echo $draws; ?>" required>

    <br><br>

    Number of Losses:
    <input type="text" name="losses" value="<?php echo $losses; ?>" required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate">

    <br><br>

    <?php
    if ($error != "") {
        echo $error;
    } elseif ($games !== "") {
        echo "Total Games Played = $games<br>";
        echo "Total Points Obtained = $points";
    }
    ?>
</form>