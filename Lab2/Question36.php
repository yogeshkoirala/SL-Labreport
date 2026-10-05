<?php
$income = "";
$gender = "";
$showResult = false;

if (isset($_POST["calculate"])) {
    $income = (float)$_POST["income"];
    $gender = $_POST["gender"];

    $amount1 = min($income, 1000000);
    $amount2 = $income > 1000000 ? min($income - 1000000, 500000) : 0;
    $amount3 = $income > 1500000 ? min($income - 1500000, 1000000) : 0;
    $amount4 = $income > 2500000 ? min($income - 2500000, 1500000) : 0;
    $amount5 = $income > 4000000 ? $income - 4000000 : 0;

    $tax1 = $amount1 * 0.01;
    $tax2 = $amount2 * 0.10;
    $tax3 = $amount3 * 0.20;
    $tax4 = $amount4 * 0.27;
    $tax5 = $amount5 * 0.29;

    $totalTax = $tax1 + $tax2 + $tax3 + $tax4 + $tax5;
    $discount = ($gender == "Female") ? $totalTax * 0.10 : 0;
    $totalTax -= $discount;
    $netIncome = $income - $totalTax;

    $showResult = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Annual Income Tax</title>

    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            margin: 15px;
            font-size: 12px;
        }

        .container {
            width: 650px;
            max-width: 100%;
            background: white;
            padding: 15px;
            border: 1px solid #ccc;
        }

        h3 { margin: 5px 0 15px; font-size: 17px; }

        label {
            display: block;
            margin: 8px 0 3px;
            font-weight: bold;
        }

        input, select { padding: 6px; box-sizing: border-box; }
        .income { width: 250px; }
        select { width: 150px; }

        input[type="submit"] {
            margin-top: 12px;
            padding: 7px 15px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        .result { margin-top: 20px; }
        .result h4 { margin: 5px 0 10px; font-size: 15px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #999;
            padding: 6px;
            text-align: center;
        }

        th { background: #e8e8e8; }

        .summary {
            border: 1px solid #ccc;
            padding: 10px;
            line-height: 1.8;
        }
    </style>
</head>

<body>

<div class="container">

    <h3>Annual Income Tax Calculator</h3>

    <form method="post">

        <label>Annual Taxable Income:</label>
        <input type="text" name="income" class="income"
               value="<?php echo htmlspecialchars($income); ?>" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" <?php if ($gender=="Male") echo "selected"; ?>>Male</option>
            <option value="Female" <?php if ($gender=="Female") echo "selected"; ?>>Female</option>
        </select>

        <br>
        <input type="submit" name="calculate" value="Calculate Tax">
    </form>

    <?php if ($showResult) { ?>

    <div class="result">

        <h4>Tax Calculation Result</h4>

        <table>
            <tr>
                <th>Slab</th>
                <th>Income Amount (NPR)</th>
                <th>Rate</th>
                <th>Tax (NPR)</th>
            </tr>

            <?php
            $slabs = [
                ["First Slab", $amount1, "1%", $tax1],
                ["Second Slab", $amount2, "10%", $tax2],
                ["Third Slab", $amount3, "20%", $tax3],
                ["Fourth Slab", $amount4, "27%", $tax4],
                ["Fifth Slab", $amount5, "29%", $tax5]
            ];

            foreach ($slabs as $slab) {
                if ($slab[1] > 0) {
                    echo "<tr>
                            <td>{$slab[0]}</td>
                            <td>" . number_format($slab[1], 2) . "</td>
                            <td>{$slab[2]}</td>
                            <td>" . number_format($slab[3], 2) . "</td>
                          </tr>";
                }
            }
            ?>
        </table>

        <div class="summary">

            <b>Annual Taxable Income:</b>
            NPR <?php echo number_format($income, 2); ?><br>

            <b>Gender:</b>
            <?php echo htmlspecialchars($gender); ?><br>

            <?php if ($gender == "Female") { ?>
                <b>Female Tax Discount (10%):</b>
                NPR <?php echo number_format($discount, 2); ?><br>
            <?php } ?>

            <b>Total Tax Payable:</b>
            NPR <?php echo number_format($totalTax, 2); ?><br>

            <b>Net Income After Tax:</b>
            NPR <?php echo number_format($netIncome, 2); ?>

        </div>

    </div>

    <?php } ?>

</div>

</body>
</html>