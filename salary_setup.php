<?php
session_start();
require_once "../config/database.php";

$message = "";

$staff_sql = "SELECT staff_id, staff_name FROM staff ORDER BY staff_name ASC";
$staff_result = mysqli_query($conn, $staff_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staff_id = (int)$_POST['staff_id'];
    $salary_month = $_POST['salary_month'];
    $basic_salary = (float)$_POST['basic_salary'];
    $allowances = (float)$_POST['allowances'];
    $deductions = (float)$_POST['deductions'];

    $net_salary = $basic_salary + $allowances - $deductions;

    if ($staff_id <= 0 || !preg_match('/^\d{4}-\d{2}$/', $salary_month)
        || $basic_salary < 0 || $allowances < 0
        || $deductions < 0 || $net_salary < 0) {

        $message = "Please enter valid salary details.";

    } else {

        $check = mysqli_prepare($conn,
            "SELECT salary_record_id FROM salary_records
             WHERE staff_id = ? AND salary_month = ?");

        mysqli_stmt_bind_param($check, "is", $staff_id, $salary_month);
        mysqli_stmt_execute($check);
        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "Salary record already exists for this staff and month.";
        } else {

            $stmt = mysqli_prepare($conn,
                "INSERT INTO salary_records
                (staff_id, salary_month, basic_salary, allowances, deductions, net_salary)
                VALUES (?, ?, ?, ?, ?, ?)");

            mysqli_stmt_bind_param(
                $stmt, "isdddd",
                $staff_id, $salary_month, $basic_salary,
                $allowances, $deductions, $net_salary
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Salary details saved successfully!";
            } else {
                $message = "Error saving salary details.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Setup</title>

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
            max-width: 650px;
            margin: 20px auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 { color: #0F9D91; }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
        }

        input, select {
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

        .message {
            padding: 10px;
            background: #F4FAF9;
            border-radius: 7px;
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

    <h2>Staff Salary Setup</h2>
    <p>Enter monthly salary details of staff.</p>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Staff Name</label>
        <select name="staff_id" required>
            <option value="">Select Staff</option>

            <?php while ($row = mysqli_fetch_assoc($staff_result)) { ?>
                <option value="<?php echo $row['staff_id']; ?>">
                    <?php echo htmlspecialchars($row['staff_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Salary Month</label>
        <input type="month" name="salary_month" required>

        <label>Basic Salary (₹)</label>
        <input type="number" id="basic_salary" name="basic_salary"
            min="0" step="0.01" required oninput="calculateSalary()">

        <label>Allowances (₹)</label>
        <input type="number" id="allowances" name="allowances"
            min="0" step="0.01" value="0" required oninput="calculateSalary()">

        <label>Deductions (₹)</label>
        <input type="number" id="deductions" name="deductions"
            min="0" step="0.01" value="0" required oninput="calculateSalary()">

        <label>Net Salary (₹)</label>
        <input type="number" id="net_salary" readonly>

        <button type="submit">Save Salary Details</button>

    </form>

</div>

<script>
function calculateSalary() {
    let basic = parseFloat(document.getElementById("basic_salary").value) || 0;
    let allowances = parseFloat(document.getElementById("allowances").value) || 0;
    let deductions = parseFloat(document.getElementById("deductions").value) || 0;

    let net = basic + allowances - deductions;

    document.getElementById("net_salary").value =
        net >= 0 ? net.toFixed(2) : "0.00";
}
</script>

</body>
</html>