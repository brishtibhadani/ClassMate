<?php
session_start();
require_once "../config/database.php";

$salary = null;
$error = "";

if (isset($_POST['show_slip'])) {

    $staff_id = $_POST['staff_id'];
    $salary_month = $_POST['salary_month'];

    $sql = "SELECT sr.*, s.staff_name
            FROM salary_records sr
            JOIN staff s ON sr.staff_id = s.staff_id
            WHERE sr.staff_id = ?
            AND sr.salary_month = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $staff_id, $salary_month);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $salary = mysqli_fetch_assoc($result);

    if (!$salary) {
        $error = "No salary record found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Salary Slip</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4FAF9;
            font-family: Poppins, sans-serif;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #123B3A;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 12px 22px;
            margin-top: 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .slip {
            margin-top: 30px;
            border: 1px solid #ccc;
            padding: 25px;
        }

        .slip p {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .net {
            color: #0F9D91;
            font-size: 20px;
            font-weight: bold;
        }

        @media print {
            body { background: white; padding: 0; }
            .container { box-shadow: none; }
            .form-section, .print-btn { display: none; }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Salary Slip</h2>

    <div class="form-section">
        <form method="POST">

            <label>Staff Name</label>
            <select name="staff_id" required>
                <option value="">Select Staff</option>

                <?php
                $staff_query = mysqli_query(
                    $conn,
                    "SELECT staff_id, staff_name FROM staff ORDER BY staff_name"
                );

                while ($staff = mysqli_fetch_assoc($staff_query)) {
                ?>
                    <option value="<?php echo $staff['staff_id']; ?>"
                        <?php if(isset($_POST['staff_id']) && $_POST['staff_id'] == $staff['staff_id']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($staff['staff_name']); ?>
                    </option>
                <?php } ?>
            </select>

            <label>Salary Month</label>
            <input type="month" name="salary_month"
                   value="<?php echo htmlspecialchars($_POST['salary_month'] ?? ''); ?>"
                   required>

            <button type="submit" name="show_slip">Generate Salary Slip</button>

        </form>
    </div>

    <?php if ($error != "") { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <?php if ($salary) { ?>

        <div class="slip">

            <h2>COACHING CLASS MANAGEMENT SYSTEM</h2>
            <h3 style="text-align:center;">Salary Slip</h3>

            <p><b>Staff Name:</b>
                <?php echo htmlspecialchars($salary['staff_name']); ?>
            </p>

            <p><b>Salary Month:</b>
                <?php echo htmlspecialchars($salary['salary_month']); ?>
            </p>

            <p><b>Basic Salary:</b>
                ₹<?php echo number_format($salary['basic_salary'], 2); ?>
            </p>

            <p><b>Allowances:</b>
                ₹<?php echo number_format($salary['allowances'], 2); ?>
            </p>

            <p><b>Deductions:</b>
                ₹<?php echo number_format($salary['deductions'], 2); ?>
            </p>

            <p class="net"><b>Net Salary:</b>
                ₹<?php echo number_format($salary['net_salary'], 2); ?>
            </p>

        </div>

        <button class="print-btn" onclick="window.print()">
            Print Salary Slip
        </button>

    <?php } ?>

</div>

</body>
</html>