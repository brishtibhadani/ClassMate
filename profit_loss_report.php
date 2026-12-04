<?php
session_start();
require_once "../config/database.php";

$collection_sql = "SELECT SUM(payment_amount) AS total_collection FROM fee_collections";
$collection_result = mysqli_query($conn, $collection_sql);
$collection_data = mysqli_fetch_assoc($collection_result);

$total_collection = $collection_data['total_collection'] ?? 0;

$expense_sql = "SELECT SUM(amount) AS total_expense FROM expenses";
$expense_result = mysqli_query($conn, $expense_sql);
$expense_data = mysqli_fetch_assoc($expense_result);

$total_expense = $expense_data['total_expense'] ?? 0;

$profit_loss = $total_collection - $total_expense;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profit Loss Report</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4FAF9;
            font-family: 'Poppins', sans-serif;
            padding: 30px;
            color: #333;
        }

        .report-container {
            max-width: 1000px;
            margin: auto;
        }

        .report-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            margin-top: 25px;
        }

        .summary {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .summary-card {
            flex: 1;
            min-width: 220px;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .summary-card h3 {
            color: #555;
        }

        .summary-card p {
            font-size: 25px;
            font-weight: bold;
            color: #0F9D91;
        }

        .print-btn {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="report-container">

    <h2>Profit / Loss Report</h2>

    <div class="summary">

        <div class="summary-card">
            <h3>Total Collection</h3>
            <p>₹ <?php echo number_format($total_collection, 2); ?></p>
        </div>

        <div class="summary-card">
            <h3>Total Expense</h3>
            <p>₹ <?php echo number_format($total_expense, 2); ?></p>
        </div>

        <div class="summary-card">
            <h3>Profit / Loss</h3>
            <p>₹ <?php echo number_format(abs($profit_loss), 2); ?></p>

            <?php if ($profit_loss >= 0) { ?>
                <strong>Profit</strong>
            <?php } else { ?>
                <strong>Loss</strong>
            <?php } ?>
        </div>

    </div>

    <div class="report-card">
        <h3>Financial Summary</h3>

        <p>Total Collection: ₹ <?php echo number_format($total_collection, 2); ?></p>
        <p>Total Expense: ₹ <?php echo number_format($total_expense, 2); ?></p>
        <p>Net Profit / Loss: ₹ <?php echo number_format($profit_loss, 2); ?></p>

        <button class="print-btn" onclick="window.print()">Print Report</button>
    </div>

</div>

</body>
</html>