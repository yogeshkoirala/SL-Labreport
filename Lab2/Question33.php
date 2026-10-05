<?php

$email = "";
$subject = "";
$message = "";
$result = "";

if (isset($_POST["send"])) {

    $email = $_POST["email"];
    $subject = $_POST["subject"];
    $message = $_POST["message"];

    if (mail($email, $subject, $message)) {
        $result = "Email sent successfully.";
    } else {
        $result = "Failed to send email.";
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Send Email Notification</title>
</head>

<body>

<h3>Send Email Notification</h3>

<form method="post">

    Email Address:
    <input type="email"
           name="email"
           value="<?php echo htmlspecialchars($email); ?>"
           required>

    <br><br>

    Subject:
    <input type="text"
           name="subject"
           value="<?php echo htmlspecialchars($subject); ?>"
           required>

    <br><br>

    Message:
    <textarea name="message" required><?php echo htmlspecialchars($message); ?></textarea>

    <br><br>

    <input type="submit"
           name="send"
           value="Send Email">

</form>

<?php
if ($result != "") {
    echo "<p><b>$result</b></p>";
}
?>

</body>

</html>