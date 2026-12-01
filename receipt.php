<?php
session_start();
include '../config/database.php';

$receipt = null;

if (isset($_GET['receipt_number'])) {
    $receipt_number = $_GET['receipt_number'];

    $sql = "SELECT fc.receipt_number, fc.payment_amount,
                   fc.payment_date, fc.payment_mode,
                   s.student_name,
                   fi.installment_name
            FROM fee_collections fc
            JOIN students s ON fc.student_id = s.student_id
            JOIN fee_installments fi ON fc.installment_id = fi.installment_id
            WHERE fc.receipt_number = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $receipt_number);
    $stmt->execute();
    $result = $stmt->get_result();
    $receipt = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="main-content">
    <div class="content-box">
        <h2>Coaching Class Management System</h2>
        <h3>Payment Receipt</h3>

        <?php if ($receipt) { ?>

            <p><strong>Receipt Number:</strong>
                <?php echo htmlspecialchars($receipt['receipt_number']); ?></p>

            <p><strong>Student Name:</strong>
                <?php echo htmlspecialchars($receipt['student_name']); ?></p>

            <p><strong>Installment:</strong>
                <?php echo htmlspecialchars($receipt['installment_name']); ?></p>

            <p><strong>Payment Amount:</strong>
                ₹<?php echo htmlspecialchars($receipt['payment_amount']); ?></p>

            <p><strong>Payment Date:</strong>
                <?php echo htmlspecialchars($receipt['payment_date']); ?></p>

            <p><strong>Payment Mode:</strong>
                <?php echo htmlspecialchars($receipt['payment_mode']); ?></p>

            <button onclick="window.print()">Print Receipt</button>

        <?php } else { ?>

            <p>Receipt not found.</p>

        <?php } ?>
    </div>
</div>

</body>
</html>