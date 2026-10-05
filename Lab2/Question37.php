<?php

$name = $address = $username = $email = $password = $website = $phone = $gender = $course = "";
$errors = [];
$success = false;

if (isset($_POST["submit"])) {

    $name = trim($_POST["name"]);
    $address = trim($_POST["address"]);
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $website = trim($_POST["website"]);
    $phone = trim($_POST["phone"]);
    $gender = $_POST["gender"] ?? "";
    $course = $_POST["course"] ?? "";

    if ($name == "" || !preg_match("/^[a-zA-Z ]+$/", $name))
        $errors[] = "Name must contain only letters and spaces.";

     if ($address == "")
        $errors[] = "Address is required.";

    if ($username == "" || !preg_match("/^[a-zA-Z0-9_]+$/", $username))
        $errors[] = "Username can contain only letters, numbers and underscores.";

    if ($email == "" || !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Enter a valid email address.";

    if ($password == "" ||
        !preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/", $password))
        $errors[] = "Password must be 8+ characters with uppercase, lowercase, digit and special character.";

    if ($website == "" || !filter_var($website, FILTER_VALIDATE_URL))
        $errors[] = "Enter a valid website URL.";

    if ($phone == "" || !preg_match("/^(96|97|98)[0-9]{8}$/", $phone))
        $errors[] = "Phone must contain 10 digits and start with 96, 97 or 98.";

    if ($gender == "")
        $errors[] = "Please select a gender.";

    $validCourses = ["BCA", "BIM", "BBS", "CSIT"];

    if ($course == "" || !in_array($course, $validCourses))
        $errors[] = "Please select a valid course.";

    if (empty($errors))
        $success = true;
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Form Validation</title>

    <style>

        body {
            font-family: Arial;
            background-color: #f5f5f5;
            margin: 10px;
            font-size: 10px;
        }

        .container {
            width: 450px;
            background-color: white;
            padding: 10px;
            border: 1px solid #ccc;
        }

        h3 {
            margin: 3px 0 10px;
            font-size: 14px;
        }

        label {
            display: block;
            margin: 5px 0 2px;
            font-weight: bold;
        }

        input,
        select {
            padding: 4px;
            box-sizing: border-box;
            font-family: Arial;
            font-size: 10px;
        }

        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
        }

        .gender input {
            width: auto;
        }

        input[type="submit"] {
            margin-top: 8px;
            padding: 5px 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
        }

        .errors,
        .success {
            margin-top: 10px;
            padding: 7px;
        }

        .errors {
            background-color: #ffe6e6;
            border: 1px solid #ff9999;
        }

        .success {
            background-color: #e6ffe6;
            border: 1px solid #8ccc8c;
        }

        .errors p,
        .success p {
            margin: 2px 0;
        }

    </style>

</head>

<body>

<div class="container">

    <h3>Registration Form</h3>

    <form method="post">

        <label>Name:</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($name); ?>">

        <label>Address:</label>
        <input type="text" name="address"
               value="<?php echo htmlspecialchars($address); ?>">

        <label>Username:</label>
        <input type="text" name="username"
               value="<?php echo htmlspecialchars($username); ?>">

        <label>Email:</label>
        <input type="text" name="email"
               value="<?php echo htmlspecialchars($email); ?>">

        <label>Password:</label>
        <input type="password" name="password">

        <label>Website:</label>
        <input type="text" name="website"
               value="<?php echo htmlspecialchars($website); ?>">

        <label>Phone:</label>
        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($phone); ?>">

        <label>Gender:</label>

        <div class="gender">

            <input type="radio" name="gender" value="Male"
                <?php if ($gender == "Male") echo "checked"; ?>> Male

            <input type="radio" name="gender" value="Female"
                <?php if ($gender == "Female") echo "checked"; ?>> Female

        </div>

        <label>Course:</label>

        <select name="course">

            <option value="">Select Course</option>

            <option value="BCA"
                <?php if ($course == "BCA") echo "selected"; ?>>
                BCA
            </option>

            <option value="BIM"
                <?php if ($course == "BIM") echo "selected"; ?>>
                BIM
            </option>

            <option value="BBS"
                <?php if ($course == "BBS") echo "selected"; ?>>
                BBS
            </option>

            <option value="CSIT"
                <?php if ($course == "CSIT") echo "selected"; ?>>
                CSIT
            </option>

        </select>

        <input type="submit" name="submit" value="Submit">

    </form>


    <?php if (!empty($errors)) { ?>

        <div class="errors">

            <b>Please correct the following errors:</b>

            <?php foreach ($errors as $error) { ?>
                <p>• <?php echo htmlspecialchars($error); ?></p>
            <?php } ?>

        </div>

    <?php } ?>


    <?php if ($success) { ?>

        <div class="success">

            <b>Form submitted successfully!</b>

            <p>Name: <?php echo htmlspecialchars($name); ?></p>
            <p>Address: <?php echo htmlspecialchars($address); ?></p>
            <p>Username: <?php echo htmlspecialchars($username); ?></p>
            <p>Email: <?php echo htmlspecialchars($email); ?></p>
            <p>Website: <?php echo htmlspecialchars($website); ?></p>
            <p>Phone: <?php echo htmlspecialchars($phone); ?></p>
            <p>Gender: <?php echo htmlspecialchars($gender); ?></p>
            <p>Course: <?php echo htmlspecialchars($course); ?></p>

        </div>

    <?php } ?>

</div>

</body>
</html>
