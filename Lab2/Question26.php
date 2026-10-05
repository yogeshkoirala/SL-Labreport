<?php
session_start();

$message = "";

$username = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin123") {

        // Create session
        $_SESSION['username'] = $username;

        // Create cookie if Remember Me is checked
        if (isset($_POST['remember'])) {
            setcookie("username", $username, time() + 3600);
        }

        $message = "Login successful!";
    } else {
        $message = "Invalid username or password!";
    }
}

// Get username from cookie
if (isset($_COOKIE['username'])) {
    $username = $_COOKIE['username'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Question 26</title>
</head>

<body>

<h1>Login (Session & Cookie)</h1>

<form method="post">

    Username:
    <input type="text" name="username"
           value="<?php echo $username; ?>" required>

    <br><br>

    Password:
    <input type="password" name="password" required>

    <br><br>

    <input type="checkbox" name="remember">
    Remember me on this computer

    <br><br>

    <input type="submit" name="login" value="Login">

</form>

<br>

<?php
echo $message;

if (isset($_SESSION['username'])) {
    echo "<br>Session: " . $_SESSION['username'];
}

if (isset($_COOKIE['username'])) {
    echo "<br>Cookie: " . $_COOKIE['username'];
}
?>

</body>
</html>