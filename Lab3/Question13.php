<?php
$conn = new mysqli("localhost", "root", "");

$conn->query("CREATE DATABASE IF NOT EXISTS lab3");
$conn->select_db("Lab3");

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)");

$conn->query("INSERT IGNORE INTO users(username,password)
VALUES ('Yogesh01','Yk123'),('admin','Admin@123')");

if (isset($_GET["username"])) {
    $username = $_GET["username"];

    $stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    echo $result->num_rows ? "Username already exists." : "Username is available.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Username Availability</title>
<style>
#result { margin-top:10px; font-weight:bold; }
</style>
</head>
<body>

<h2>Password Reset</h2>

<label>Username:</label>
<input type="text" id="username" onkeyup="checkUsername()">

<div id="result"></div>

<script>
function checkUsername() {
    const username = document.getElementById("username").value.trim();
    const result = document.getElementById("result");

    if (username === "") {
        result.textContent = "";
        return;
    }

    const xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            result.textContent = this.responseText;
        }
    };

    xhr.open("GET", "?username=" + encodeURIComponent(username), true);
    xhr.send();
}
</script>

</body>
</html>
