<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staff_name = trim($_POST['staff_name']);
    $designation = trim($_POST['designation']);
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
    elseif (!in_array($status, ["Active", "Inactive"])) {
        $message = "Invalid staff status.";
    }
    else {

        $stmt = mysqli_prepare($conn, "INSERT INTO staff (staff_name, designation, contact_number, email, joining_date, status) VALUES (?, ?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "ssssss", $staff_name, $designation, $contact_number, $email, $joining_date, $status);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Office Staff added successfully!";
        } else {
            $message = "Error saving staff details.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Office Staff Form</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #F4FAF9;
    color: #333333;
}

.container {
    max-width: 650px;
    margin: 40px auto;
    background: #FFFFFF;
    padding: 30px;
    border-radius: 14px;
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
    font-weight: 600;
    color: #333333;
}

input, select {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border: 1px solid #D5E5E3;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
    outline: none;
}

input:focus, select:focus {
    border-color: #0F9D91;
    box-shadow: 0 0 0 2px rgba(15,157,145,0.12);
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 25px;
    border: none;
    background: #0F9D91;
    color: white;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #123B3A;
}

.message {
    text-align: center;
    color: #0F9D91;
    font-weight: bold;
    margin-bottom: 15px;
}

.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    text-decoration: none;
    color: #0F9D91;
    font-weight: 500;
}

.back:hover {
    color: #123B3A;
}

@media (max-width: 600px) {
    .container {
        margin: 20px;
        padding: 20px;
    }
}
    </style>
</head>

<body>

<div class="container">

    <h2>Office Staff Registration</h2>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Staff Name</label>
        <input type="text" name="staff_name" required>

        <label>Designation</label>
        <input type="text" name="designation" placeholder="Enter designation" required>

        <label>Contact Number</label>
        <input type="text" name="contact_number" maxlength="20" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Joining Date</label>
        <input type="date" name="joining_date" required>

        <label>Status</label>
        <select name="status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>

        <button type="submit">Add Office Staff</button>

    </form>

    <a class="back" href="../index.php">Back to Dashboard</a>

</div>

</body>
</html>