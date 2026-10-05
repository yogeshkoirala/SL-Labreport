<?php

$principal = "";
$rate = "";
$time = "";
$result = "";

if (isset($_POST["calculate"])) {

    $principal = $_POST["principal"];
    $rate = $_POST["rate"];
    $time = $_POST["time"];

    $interest = ($principal * $rate * $time) / 100;
    $totalAmount = $principal + $interest;

    $result = "Simple Interest = " . $interest .
              "<br>Total Amount = " . $totalAmount;
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Simple Interest</title>

</head>

<body>

<h3>Simple Interest Calculation</h3>

<form method="post">

    Principal:
    <input type="text"
           name="principal"
           value="<?php echo htmlspecialchars($principal); ?>"
           required>

    <br><br>

    Rate:
    <input type="text"
           name="rate"
           value="<?php echo htmlspecialchars($rate); ?>"
           required>

    <br><br>

    Time:
    <input type="text"
           name="time"
           value="<?php echo htmlspecialchars($time); ?>"
           required>

    <br><br>

    <input type="submit"
           name="calculate"
           value="Calculate">

</form>

<?php

if ($result != "") {
    echo "<p><b>Output:</b><br>$result</p>";
}

?>

</body>

</html>