<?php
$message = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $dob = $_POST['dob'];
    $phone = trim($_POST['phone']);

    $errors = array();

    if (strlen($username) < 8) {
        $errors[] = "Username must contain at least 8 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    $date = DateTime::createFromFormat('Y-m-d', $dob);

    if (!$date || $date->format('Y-m-d') != $dob) {
        $errors[] = "Enter a valid date of birth.";
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must contain exactly 10 digits.";
    }

    if (empty($errors)) {
        $message = "Registration successful!";
    } else {
        $message = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>User Registration Form</h2>

<form method="post">

    Username:
    <input type="text" name="username" required
           value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>">
    <br><br>

    Email:
    <input type="email" name="email" required
           value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
    <br><br>

    Date of Birth:
    <input type="date" name="dob" required
           value="<?php echo isset($_POST['dob']) ? $_POST['dob'] : ''; ?>">
    <br><br>

    Phone:
    <input type="text" name="phone" required
           value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
    <br><br>

    <input type="submit" name="register" value="Register">

</form>

<br>

<?php
if (isset($_POST['register']) && empty($errors)) {
    echo "<h3>Registered User Details</h3>";
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Date of Birth: " . htmlspecialchars($dob) . "<br>";
    echo "Phone: " . htmlspecialchars($phone) . "<br>";
}

if ($message != "") {
    echo "<p>$message</p>";
}
?>

</body>
</html>
