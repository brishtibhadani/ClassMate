<?php
session_start();
include '../config/database.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST['student_id'];
    $installment_id = $_POST['installment_id'];
    $payment_amount = $_POST['payment_amount'];
    $payment_date = $_POST['payment_date'];
    $payment_mode = $_POST['payment_mode'];
    $receipt_number = $_POST['receipt_number'];

    $check = $conn->prepare(
    "SELECT fee_collection_id FROM fee_collections WHERE receipt_number = ?"
);

$check->bind_param("s", $receipt_number);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows > 0) {
    $error = "Receipt Number already exists!";
} else {

   $sql = "INSERT INTO fee_collections
(student_id, installment_id, payment_amount, payment_date, payment_mode, receipt_number)
VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
    "iidsss",
    $student_id,
    $installment_id,
    $payment_amount,
    $payment_date,
    $payment_mode,
    $receipt_number
);

    if ($stmt->execute()) {
        $success = "Fee payment saved successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Collection</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Class<span>Mate</span></h2>

    <p>MAIN MENU</p>

    <ul>
        <li><a href="../index.php">Dashboard</a></li>
        <li><a href="#">Academic</a></li>
        <li><a href="#" class="active">Finance</a></li>
        <li><a href="#">Staff</a></li>
        <li><a href="#">Reports</a></li>
        <li><a href="#">Settings</a></li>
    </ul>
</div>

<div class="main-content">

    <div class="navbar">
       <h3>ClassMate / Workspace</h3>
       <span>Fee Management</span>
    </div>

    <div class="page-header">
        <h2>Fee Collection</h2>
        <p>Manage student fee payments</p>
    </div>

    <div class="content-box">
        <h3>Edit Fee Collection</h3>
        <?php if ($success != "") { ?>
    <p style="color: green;"><?php echo $success; ?></p>
<?php } ?>

<?php if ($error != "") { ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php } ?>

        <form method="POST">

            <div class="form-group">
    <label>Student Name</label>
    <select name="student_id" required>
        <option value="">Select Student</option>

        <?php
        $students = $conn->query("SELECT student_id, student_name FROM students");

        while ($row = $students->fetch_assoc()) {
            echo "<option value='" . $row['student_id'] . "'>"
                . $row['student_name'] .
                "</option>";
        }
        ?>
    </select>
</div>
            
 <div class="form-group">
    <label>Fee Installment</label>
    <select name="installment_id" required>
        <option value="">Select Installment</option>

        <?php
        $installments = $conn->query("SELECT installment_id, installment_name FROM fee_installments");

        while ($row = $installments->fetch_assoc()) {
            echo "<option value='" . $row['installment_id'] . "'>"
                . $row['installment_name'] .
                "</option>";
        }
        ?>
    </select>
</div>

<div class="form-group">
    <label>Payment Amount</label>
    <input type="number" name="payment_amount"
           placeholder="Enter payment amount"
           step="0.01" min="1" required>
</div>

<div class="form-group">
    <label>Payment Mode</label>
    <select name="payment_mode" required>
        <option value="">Select Payment Mode</option>
        <option value="Cash">Cash</option>
        <option value="UPI">UPI</option>
        <option value="Bank Transfer">Bank Transfer</option>
        <option value="Cheque">Cheque</option>
    </select>
</div>       

<div class="form-group">
    <label>Payment Date</label>
    <input type="date" name="payment_date" required>
</div>

<div class="form-group">
    <label>Receipt Number</label>
    <input type="text" name="receipt_number"
           placeholder="Enter Receipt Number" required>
</div>
            <button type="submit">Save Changes</button>

        </form>
    </div>

</div>

</body>
</html>