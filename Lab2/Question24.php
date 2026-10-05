<?php

$students = [
    [1, "Rajesh", 25, 56, 89, 57, 64, 98],
    [2, "Hari", 5, 56, 89, 57, 64, 98],
    [3, "Shyam", 6, 54, 79, 57, 69, 98],
    [4, "Rita", 10, 16, 89, 56, 64, 98],
    [5, "Gita", 4, 56, 89, 57, 69, 98],
    [6, "Sita", 24, 56, 99, 57, 24, 98],
    [7, "Sangita", 24, 56, 99, 57, 24, 98],
    
];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Ledger</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            font-size: 20px;
        }

        table {
            border-collapse: collapse;
            width: 55%;
        }

        th, td {
            border: 1px solid #999;
            padding: 4px 6px;
            text-align: left;
            font-size: 11px;
        }

        th {
            background-color: #eeeeee;
        }

        /* Green rows: 1, 2, 3 and 5 */
        .green {
            background-color: #20e68a;
        }

        /* Red rows: 4, 6, 7 and 8 */
        .red {
            background-color: #ff2222;
        }
    </style>
</head>

<body>

<h2>Mark Ledger</h2>

<table>

    <tr>
        <th>SN</th>
        <th>Name</th>
        <th>Roll</th>
        <th>Web Tech II</th>
        <th>DBMS</th>
        <th>Economics</th>
        <th>DSA</th>
        <th>Account</th>
        <th>Total</th>
        <th>Result</th>
    </tr>

    <?php foreach ($students as $student): ?>

        <?php
            $total = $student[3] + $student[4] + $student[5] + $student[6] + $student[7];

            $result = "Pass";

            for ($i = 3; $i <= 7; $i++) {
                if ($student[$i] < 40) {
                    $result = "Fail";
                    break;
                }
            }

            // Green for 1,2,3,5 and red for 4,6,7,8
            if (in_array($student[0], [1, 2, 3, 5])) {
                $rowClass = "green";
            } else {
                $rowClass = "red";
            }
        ?>

        <tr class="<?php echo $rowClass; ?>">
            <td><?php echo $student[0]; ?></td>
            <td><?php echo $student[1]; ?></td>
            <td><?php echo $student[2]; ?></td>
            <td><?php echo $student[3]; ?></td>
            <td><?php echo $student[4]; ?></td>
            <td><?php echo $student[5]; ?></td>
            <td><?php echo $student[6]; ?></td>
            <td><?php echo $student[7]; ?></td>
            <td><?php echo $total; ?></td>
            <td><?php echo $result; ?></td>
        </tr>

    <?php endforeach; ?>

</table>

</body>
</html>