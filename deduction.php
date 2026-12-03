<?php
session_start();
require_once "../config/database.php";

$message = "";

$staff_sql = "SELECT staff_id, staff_name FROM staff ORDER BY staff_name ASC";
$staff_result = mysqli_query($conn, $staff_sql);

$salary_sql = "SELECT staff_id, salary_month, basic_salary, allowances, deductions
               FROM salary_records
               ORDER BY salary_month DESC";
$salary_result = mysqli_query($conn, $salary_sql);

$salary_records = [];
while ($row = mysqli_fetch_assoc($salary_result)) {
    $salary_records[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staff_id = (int)$_POST['staff_id'];
    $salary_month = $_POST['salary_month'];
    $deduction_type = trim($_POST['deduction_type']);
    $deduction_amount = (float)$_POST['deduction_amount'];
    $remarks = trim($_POST['remarks']);

    if ($staff_id <= 0 || $deduction_type == "" || $deduction_amount < 0) {
        $message = "Please enter valid deduction details.";
    } else {

        $stmt = mysqli_prepare($conn,
            "UPDATE salary_records
             SET deductions = deductions + ?,
                 net_salary = basic_salary + allowances - (deductions + ?)
             WHERE staff_id = ? AND salary_month = ?");

        mysqli_stmt_bind_param(
            $stmt, "ddis",
            $deduction_amount, $deduction_amount,
            $staff_id, $salary_month
        );

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            $message = "Deduction added successfully!";
        } else {
            $message = "Salary record not found or deduction could not be added.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Deduction Form</title>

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

        input, select, textarea {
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

    <h2>Staff Deduction Form</h2>
    <p>Enter monthly salary deduction details.</p>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Staff Name</label>
        <select name="staff_id" id="staff_id" required>
            <option value="">Select Staff</option>
            <?php while ($row = mysqli_fetch_assoc($staff_result)) { ?>
                <option value="<?php echo $row['staff_id']; ?>">
                    <?php echo htmlspecialchars($row['staff_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Salary Month</label>
        <select name="salary_month" id="salary_month" required>
            <option value="">Select Salary Month</option>
            <?php foreach ($salary_records as $row) { ?>
                <option value="<?php echo htmlspecialchars($row['salary_month']); ?>"
                    data-staff="<?php echo $row['staff_id']; ?>">
                    <?php echo htmlspecialchars($row['salary_month']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Deduction Type</label>
        <select name="deduction_type" required>
            <option value="">Select Deduction Type</option>
            <option value="Late Coming">Late Coming</option>
            <option value="Leave Deduction">Leave Deduction</option>
            <option value="Advance Salary">Advance Salary</option>
            <option value="Other">Other</option>
        </select>

        <label>Deduction Amount (₹)</label>
        <input type="number" name="deduction_amount"
            min="0.01" step="0.01" required>

        <label>Remarks</label>
        <textarea name="remarks" rows="3"
            placeholder="Enter deduction remarks"></textarea>

        <button type="submit">Save Deduction</button>

    </form>

</div>

<script>
const staffSelect = document.getElementById("staff_id");
const monthSelect = document.getElementById("salary_month");

staffSelect.addEventListener("change", function () {
    const selectedStaff = this.value;

    Array.from(monthSelect.options).forEach(function(option, index) {
        if (index === 0) return;

        option.hidden = option.dataset.staff !== selectedStaff;
    });

    monthSelect.value = "";
});
</script>

</body>
</html>