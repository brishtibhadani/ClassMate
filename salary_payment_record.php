<?php
session_start();
require_once "../config/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Payment Record</title>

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

        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #333333;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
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

        button:hover {
            background: #123B3A;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Salary Payment Record</h2>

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
                <option value="<?php echo $staff['staff_id']; ?>">
                    <?php echo htmlspecialchars($staff['staff_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Payment Date</label>
        <input type="date" name="payment_date" required>

        <label>Payment Month</label>
        <input type="month" name="payment_month" required>

        <label>Payment Amount</label>
        <input type="number" name="amount" step="0.01"
               min="0.01" placeholder="Enter Amount" required>

        <label>Payment Mode</label>
        <select name="payment_mode" required>
            <option value="">Select Payment Mode</option>
            <option value="Cash">Cash</option>
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="UPI">UPI</option>
            <option value="Cheque">Cheque</option>
        </select>

        <label>Payment Status</label>
        <select name="payment_status" required>
            <option value="">Select Status</option>
            <option value="Paid">Paid</option>
            <option value="Pending">Pending</option>
        </select>

        <label>Approval Status</label>
        <select name="approval_status" required>
            <option value="">Select Approval Status</option>
            <option value="Approved">Approved</option>
            <option value="Pending">Pending</option>
            <option value="Rejected">Rejected</option>
        </select>

        <button type="submit" name="save_payment" disabled>
            Save Payment
        </button>

    </form>

</div>

</body>
</html>