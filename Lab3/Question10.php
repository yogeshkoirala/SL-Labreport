<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userid = $_POST["userid"];
    $password = $_POST["password"];

    if ($userid == "admin" && $password == "12345")
        echo "valid";
    else
        echo "invalid";

    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AJAX Login</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body { font-family: Arial; }
        #login { width: 250px; padding: 15px; border: 1px solid #ccc; }
        input { width: 230px; padding: 6px; margin: 5px 0; }
        button { padding: 6px 15px; }
    </style>
</head>

<body>

<h2>Login Form</h2>

<div id="login">

    <div id="form">
        User ID: <input type="text" id="userid"><br>
        Password: <input type="password" id="password"><br>
        <button type="button" id="loginBtn">Login</button>
    </div>

    <p id="message"></p>

</div>

<script>
$(document).ready(function() {

    $("#loginBtn").click(function() {

        $.ajax({
            url: "Question10.php",
            type: "POST",
            data: {
                userid: $("#userid").val(),
                password: $("#password").val()
            },

            success: function(response) {
                if (response.trim() == "valid") {
                    $("#form").hide();
                    $("#message").css("color", "green").text("Welcome!");
                } else {
                    $("#message").css("color", "red").text("Invalid login. Try again.");
                }
            },

            error: function() {
                $("#message").text("Error connecting to server.");
            }
        });

    });

});
</script>

</body>
</html>