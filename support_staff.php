<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staff_name = trim($_POST['staff_name']);
    $designation = $_POST['designation'];
    $contact_number = trim($_POST['contact_number']);
    $email = trim($_POST['email']);
    $joining_date = $_POST['joining_date'];
    $status = $_POST['status'];

    if (!preg_match("/^[A-Za-z ]{2,100}$/", $staff_name)) {
        $message = "Please enter a valid staff name.";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $contact_number)) {
        $message = "Contact number must be exactly 10 digits.";
    }
    else {

        $stmt = mysqli_prepare($conn, "INSERT INTO staff (staff_name, designation, contact_number, email, joining_date, status) VALUES (?, ?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "ssssss", $staff_name, $designation, $contact_number, $email, $joining_date, $status);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Support Staff added successfully!";
        } else {
            $message = "Error saving staff details.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Support Staff Form</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #F4FAF9;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #123B3A;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            border: none;
            background: #0F9D91;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #123B3A;
        }

        .message {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #123B3A;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Support Staff Registration</h2>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Staff Name</label>
        <input type="text" name="staff_name" required>

        <label>Designation</label>
        <select name="designation" required>
            <option value="">Select Designation</option>
            <option value="Cleaner">Cleaner</option>
            <option value="Security">Security</option>
            <option value="Peon">Peon</option>
            <option value="Other Support Staff">Other Support Staff</option>
        </select>

        <label>Contact Number</label>
        <input type="text" name="contact_number" maxlength="10" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Joining Date</label>
        <input type="date" name="joining_date" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>

        <button type="submit">Add Support Staff</button>

    </form>

    <a class="back" href="../index.php">Back to Dashboard</a>

</div>

</body>
</html>