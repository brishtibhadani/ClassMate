<?php
include '../config/database.php';

$message = "";

if (isset($_POST['save_installment'])) {

    $fee_structure_id = $_POST['fee_structure_id'];
    $installment_name = $_POST['installment_name'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];

    $sql = "INSERT INTO fee_installments
            (fee_structure_id, installment_name, amount, due_date)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isds",
        $fee_structure_id,
        $installment_name,
        $amount,
        $due_date
    );

    if ($stmt->execute()) {
        $message = "Installment Added Successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Installment Form</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .installment-card {
            background: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            max-width: 650px;
            margin: 30px auto;
        }

        .installment-card h2 {
            color: #123B3A;
            margin-bottom: 25px;
        }

        .installment-card label {
            display: block;
            margin-top: 15px;
            color: #333333;
            font-weight: 500;
        }

        .installment-card input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
        }

        .installment-card button {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 7px;
            margin-top: 22px;
            cursor: pointer;
        }

        .success-message {
            color: #0F9D91;
            margin-bottom: 15px;
        }
    </style>
</head>

<body style="background:#F4FAF9;">

<div class="installment-card">

    <h2>Add Installment</h2>

    <?php if ($message != "") { ?>
        <p class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Fee Structure ID</label>
        <input type="number" name="fee_structure_id"
               value="1" required>

        <label>Installment Name</label>
        <input type="text" name="installment_name"
               placeholder="First Installment" required>

        <label>Installment Amount</label>
        <input type="number" name="amount"
               step="0.01" placeholder="2500.00" required>

        <label>Due Date</label>
        <input type="date" name="due_date" required>

        <button type="submit" name="save_installment">
            Save Installment
        </button>

    </form>

</div>

</body>
</html>