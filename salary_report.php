<?php
session_start();
require_once "../config/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Report</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4FAF9;
            font-family: Poppins, sans-serif;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #123B3A;
            margin-bottom: 25px;
        }

        .filter-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #333333;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 12px 25px;
            margin-top: 22px;
            border-radius: 6px;
            cursor: pointer;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        .report-table th {
            background: #123B3A;
            color: white;
            padding: 13px;
        }

        .report-table td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        .empty-message {
            color: #777;
            padding: 25px !important;
        }

        @media(max-width: 600px) {
            .filter-section {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 18px;
            }

            .report-table {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Salary Report</h2>

    <form method="GET">

        <div class="filter-section">

            <div>
                <label>Staff Name</label>

                <select name="staff_id">
                    <option value="">All Staff</option>

                    <?php
                    $staff_query = mysqli_query(
                        $conn,
                        "SELECT staff_id, staff_name FROM staff ORDER BY staff_name"
                    );

                    while ($staff = mysqli_fetch_assoc($staff_query)) {
                    ?>
                        <option value="<?php echo $staff['staff_id']; ?>">
                            <?php echo htmlspecialchars($staff['staff_name']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div>
                <label>Salary Month</label>
                <input type="month" name="salary_month">
            </div>

        </div>

        <button type="submit" disabled>
            Generate Report
        </button>

    </form>

    <table class="report-table">

        <thead>
            <tr>
                <th>Staff Name</th>
                <th>Salary Month</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td colspan="6" class="empty-message">
                    Salary Report Will Appear Here
                </td>
            </tr>
        </tbody>

    </table>

</div>

</body>
</html>