<?php
session_start();
require_once "../config/database.php";

$staff_result = mysqli_query(
    $conn,
    "SELECT staff_id, staff_name FROM staff ORDER BY staff_name ASC"
);

$salary = null;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staff_id = (int)$_POST['staff_id'];
    $salary_month = $_POST['salary_month'];

    $stmt = mysqli_prepare($conn,
        "SELECT sr.*, s.staff_name
         FROM salary_records sr
         INNER JOIN staff s ON sr.staff_id = s.staff_id
         WHERE sr.staff_id = ? AND sr.salary_month = ?"
    );

    mysqli_stmt_bind_param($stmt, "is", $staff_id, $salary_month);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $salary = mysqli_fetch_assoc($result);

    if (!$salary) {
        $message = "No salary record found for selected staff and month.";
    }
}

$months = mysqli_query(
    $conn,
    "SELECT DISTINCT salary_month FROM salary_records ORDER BY salary_month DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Calculation</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #F4FAF9;
            margin: 0;
            padding: 30px;
            color: #333333;
        }

        .container {
            max-width: 750px;
            margin: 20px auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #0F9D91;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
        }

        select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
            font-family: inherit;
        }

        button {
            margin-top: 22px;
            padding: 12px 22px;
            background: #0F9D91;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
        }

        .result {
            margin-top: 25px;
            padding: 20px;
            background: #F4FAF9;
            border-radius: 10px;
        }

        .result p {
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }

        .net {
            color: #0F9D91;
            font-size: 20px;
            font-weight: 600;
        }

        .message {
            color: #c0392b;
        }

        .back {
            color: #0F9D91;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="../index.php">← Back to Dashboard</a>

    <h2>Staff Salary Calculation</h2>
    <p>View monthly salary calculation of staff.</p>

    <form method="POST">

        <label>Staff Name</label>
        <select name="staff_id" required>
            <option value="">Select Staff</option>

            <?php while ($row = mysqli_fetch_assoc($staff_result)) { ?>
                <option value="<?php echo $row['staff_id']; ?>"
                    <?php if (isset($_POST['staff_id']) && $_POST['staff_id'] == $row['staff_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($row['staff_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Salary Month</label>
        <select name="salary_month" required>
            <option value="">Select Salary Month</option>

            <?php while ($row = mysqli_fetch_assoc($months)) { ?>
                <option value="<?php echo htmlspecialchars($row['salary_month']); ?>"
                    <?php if (isset($_POST['salary_month']) && $_POST['salary_month'] == $row['salary_month']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($row['salary_month']); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Calculate Salary</button>

    </form>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <?php if ($salary) { ?>

        <?php
        $basic = (float)$salary['basic_salary'];
        $allowances = (float)$salary['allowances'];
        $deductions = (float)$salary['deductions'];
        $net = $basic + $allowances - $deductions;
        ?>

        <div class="result">

            <h3>Salary Calculation Result</h3>

            <p>
                <strong>Staff Name:</strong>
                <?php echo htmlspecialchars($salary['staff_name']); ?>
            </p>

            <p>
                <strong>Salary Month:</strong>
                <?php echo htmlspecialchars($salary['salary_month']); ?>
            </p>

            <p>
                <strong>Basic Salary:</strong>
                ₹<?php echo number_format($basic, 2); ?>
            </p>

            <p>
                <strong>Allowances:</strong>
                ₹<?php echo number_format($allowances, 2); ?>
            </p>

            <p>
                <strong>Deductions:</strong>
                ₹<?php echo number_format($deductions, 2); ?>
            </p>

            <p class="net">
                Net Salary: ₹<?php echo number_format($net, 2); ?>
            </p>

        </div>

    <?php } ?>

</div>

</body>
</html>