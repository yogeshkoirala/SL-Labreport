<?php

$name = "";
$rollno = "";
$semester = "";
$NM = "";
$SL = "";
$SE = "";
$OS = "";
$DBMS = "";

$showMarksheet = false;

if (isset($_POST["generate"])) {

    $name = $_POST["name"];
    $rollno = $_POST["rollno"];
    $semester = $_POST["semester"];

    $NM = $_POST["NM"];
    $SL = $_POST["SL"];
    $SE = $_POST["SE"];
    $OS = $_POST["OS"];
    $DBMS = $_POST["DBMS"];

    $showMarksheet = true;

    $total = $NM + $SL + $SE + $OS + $DBMS;
    $percentage = $total / 5;

    if ($NM < 40 || $SL < 40 || $SE < 40 || $OS < 40 || $DBMS < 40) {

        $grade = "F";
        $result = "Fail";

    } else {

        $result = "Pass";

        if ($percentage >= 80) {
            $grade = "A+";
        } elseif ($percentage >= 70) {
            $grade = "A";
        } elseif ($percentage >= 60) {
            $grade = "B+";
        } elseif ($percentage >= 50) {
            $grade = "B";
        } elseif ($percentage >= 40) {
            $grade = "C";
        } else {
            $grade = "F";
            $result = "Fail";
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Student Mark Sheet</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 15px;
            font-size: 12px;
        }

        .container {
            width: 700px;
            max-width: 100%;
            margin: 0;
            background-color: white;
            padding: 15px;
            border: 1px solid #ccc;
        }

        h2 {
            text-align: center;
            margin: 5px 0 15px;
            font-size: 18px;
        }

        label {
            display: block;
            margin-top: 7px;
            margin-bottom: 3px;
            font-weight: bold;
        }

        input {
            padding: 6px;
            box-sizing: border-box;
        }

        .full-input {
            width: 100%;
        }

        .subjects {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 20px;
            margin-top: 5px;
        }

        .subject {
            display: flex;
            align-items: center;
        }

        .subject label {
            width: 35px;
            margin: 0;
        }

        .subject input {
            width: 100px;
        }

        input[type="submit"] {
            margin-top: 15px;
            padding: 7px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        .marksheet {
    margin-top: 20px;
    width: 100%;
    overflow-x: auto;
}

.marksheet table {
    border-collapse: collapse;
    width: 100%;
    font-size: 10px;
    white-space: nowrap;
}

.marksheet th,
.marksheet td {
    border: 1px solid #555;
    padding: 7px 8px;
    text-align: center;
}

.marksheet th {
    background-color: #ddd;
    font-size: 10px;
}

.marksheet td {
    font-size: 10px;
}

    </style>

</head>

<body>

<div class="container">

    <h2>Student Mark Sheet</h2>

    <form method="post">

        <label>Student Name:</label>
        <input type="text"
               name="name"
               class="full-input"
               value="<?php echo htmlspecialchars($name); ?>"
               required>

        <label>Roll No:</label>
        <input type="text"
               name="rollno"
               class="full-input"
               value="<?php echo htmlspecialchars($rollno); ?>"
               required>

        <label>Semester:</label>
        <input type="text"
               name="semester"
               class="full-input"
               value="<?php echo htmlspecialchars($semester); ?>"
               required>

        <label>Subject Marks:</label>

        <div class="subjects">

            <div class="subject">
                <label>NM:</label>
                <input type="text"
                       name="NM"
                       value="<?php echo htmlspecialchars($NM); ?>"
                       required>
            </div>

            <div class="subject">
                <label>SL:</label>
                <input type="text"
                       name="SL"
                       value="<?php echo htmlspecialchars($SL); ?>"
                       required>
            </div>

            <div class="subject">
                <label>SE:</label>
                <input type="text"
                       name="SE"
                       value="<?php echo htmlspecialchars($SE); ?>"
                       required>
            </div>

            <div class="subject">
                <label>OS:</label>
                <input type="text"
                       name="OS"
                       value="<?php echo htmlspecialchars($OS); ?>"
                       required>
            </div>

            <div class="subject">
                <label>DBMS:</label>
                <input type="text"
                       name="DBMS"
                       value="<?php echo htmlspecialchars($DBMS); ?>"
                       required>
            </div>

        </div>

        <input type="submit"
               name="generate"
               value="Generate Mark Sheet">

    </form>


    <?php if ($showMarksheet) { ?>

    <div class="marksheet">

        <table>

            <tr>
                <th>S.N.</th>
                <th>Name</th>
                <th>Roll No.</th>
                <th>Semester</th>
                <th>NM</th>
                <th>SL</th>
                <th>SE</th>
                <th>OS</th>
                <th>DBMS</th>
                <th>Total</th>
                <th>Percentage</th>
                <th>Grade</th>
                <th>Result</th>
            </tr>

            <tr>
                <td>1</td>
                <td><?php echo htmlspecialchars($name); ?></td>
                <td><?php echo htmlspecialchars($rollno); ?></td>
                <td><?php echo htmlspecialchars($semester); ?></td>
                <td><?php echo $NM; ?></td>
                <td><?php echo $SL; ?></td>
                <td><?php echo $SE; ?></td>
                <td><?php echo $OS; ?></td>
                <td><?php echo $DBMS; ?></td>
                <td><?php echo $total; ?></td>
                <td><?php echo number_format($percentage, 2); ?>%</td>
                <td><?php echo $grade; ?></td>
                <td><?php echo $result; ?></td>
            </tr>

        </table>

    </div>

    <?php } ?>

</div>

</body>

</html>