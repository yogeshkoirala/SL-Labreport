<?php
$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "12345") {
        $message = "Login successful!";
    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Question 25</title>
</head>
<body>

<h2>Create and Validate Login Form</h2>

<form method="post">
    Username:
    <input type="text" name="username" required
           value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>">
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="login" value="Login">
</form>

<p><?php echo $message; ?></p>

</body>
</html>
