<?php
include '../config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Fees</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .pending-container {
            padding: 30px;
            background: #F4FAF9;
            min-height: 100vh;
        }

        .pending-card {
            background: #FFFFFF;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .pending-card h2 {
            color: #123B3A;
            margin-bottom: 20px;
        }

        .pending-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pending-table th {
            background: #123B3A;
            color: white;
            padding: 13px;
            text-align: left;
        }

        .pending-table td {
            padding: 13px;
            border-bottom: 1px solid #eeeeee;
            color: #333333;
        }

        .pending-table tr:hover {
            background: #F4FAF9;
        }

        .status {
            background: #fff0e0;
            color: #b56a00;
            padding: 6px 12px;
            border-radius: 20px;
        }
    </style>
</head>

<body>

<div class="pending-container">

    <div class="pending-card">

        <h2>Pending Fees List</h2>

        <table class="pending-table">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Total Fees</th>
                    <th>Paid Amount</th>
                    <th>Pending Amount</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Pending fee records will be displayed here.
                    </td>
                </tr>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>