<!DOCTYPE html>
<html>
<head>
    <title>jQuery Form Validation</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: Arial;
            background: #f5f6fa;
        }

        form {
            width: 300px;
            padding: 15px;
            background: white;
            border: 1px solid #ddd;
        }

        h2 {
            font-size: 20px;
        }

        input[type="text"],
        input[type="password"],
        select {
            width: 280px;
            padding: 5px;
            margin: 3px 0 8px;
        }

        input[type="radio"] {
            margin: 3px;
        }

        button {
            padding: 6px 15px;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<h2>Registration Form</h2>

<form id="form">

    Name: <input type="text" id="name">
    Address: <input type="text" id="address">
    Username: <input type="text" id="username">
    Email: <input type="text" id="email">
    Password: <input type="password" id="password">
    Website: <input type="text" id="website">
    Phone: <input type="text" id="phone">

    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    Course:
    <select id="course">
        <option value="">Select Course</option>
        <option>BCA</option>
        <option>BIM</option>
        <option>CSIT</option>
    </select>

    <br>
    <button type="submit">Register</button>

    <p id="message" class="error"></p>
</form>

<script>
$(document).ready(function() {

    $("#form").submit(function(e) {
        e.preventDefault();

        let name = $("#name").val().trim();
        let address = $("#address").val().trim();
        let username = $("#username").val().trim();
        let email = $("#email").val().trim();
        let password = $("#password").val();
        let phone = $("#phone").val().trim();
        let gender = $("input[name='gender']:checked").val();
        let course = $("#course").val();

        if (name == "" || /\d/.test(name))
            $("#message").text("Enter a valid name.");

        else if (address == "")
            $("#message").text("Address is required.");

        else if (username == "" || !/^[a-zA-Z0-9_]+$/.test(username))
            $("#message").text("Enter a valid username.");

        else if (email == "" || !email.includes("@"))
            $("#message").text("Enter a valid email.");

        else if (!/^(?=.*\d)(?=.*[A-Z])(?=.*[a-z])(?=.*[^A-Za-z0-9]).{8,}$/.test(password))
            $("#message").text("Password must be 8+ characters with digit, uppercase, lowercase and special character.");

        else if (!/^(98|97|96)\d+$/.test(phone))
            $("#message").text("Phone must contain numbers and start with 98, 97 or 96.");

        else if (!gender)
            $("#message").text("Select gender.");

        else if (!course)
            $("#message").text("Select a course.");

        else
            $("#message").css("color", "green").text("Registration successful.");
    });

});
</script>

</body>
</html>