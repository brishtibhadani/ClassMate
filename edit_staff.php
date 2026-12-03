<?php
session_start();
require_once "../config/database.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Staff ID");
}

$staff_id = (int) $_GET['id'];
$message = "";

// Fetch existing staff details
$stmt = mysqli_prepare($conn, "SELECT * FROM staff WHERE staff_id = ?");
mysqli_stmt_bind_param($stmt, "i", $staff_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$staff = mysqli_fetch_assoc($result);

if (!$staff) {
    die("Staff record not found.");
}

// Update staff details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staff_name = trim($_POST['staff_name']);
    $designation = trim($_POST['designation']);
    $contact_number = trim($_POST['contact_number']);
    $email = trim($_POST['email']);
    $joining_date = $_POST['joining_date'];
    $status = $_POST['status'];

    if (!preg_match("/^[a-zA-Z ]+$/", $staff_name)) {
        $message = "Please enter a valid staff name.";
    } elseif (!preg_match("/^[0-9]{10}$/", $contact_number)) {
        $message = "Contact number must contain exactly 10 digits.";
    } elseif (!in_array($status, ["Active", "Inactive"])) {
        $message = "Please select a valid status.";
    } else {
        $update = mysqli_prepare($conn, "UPDATE staff SET staff_name=?, designation=?, contact_number=?, email=?, joining_date=?, status=? WHERE staff_id=?");
        mysqli_stmt_bind_param($update, "ssssssi", $staff_name, $designation, $contact_number, $email, $joining_date, $status, $staff_id);

        if (mysqli_stmt_execute($update)) {
            header("Location: staff_list.php");
            exit;
        } else {
            $message = "Unable to update staff details.";
        }
    }

    $staff['staff_name'] = $staff_name;
    $staff['designation'] = $designation;
    $staff['contact_number'] = $contact_number;
    $staff['email'] = $email;
    $staff['joining_date'] = $joining_date;
    $staff['status'] = $status;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Office Staff</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #F4FAF9;
            margin: 0;
            padding: 30px;
            color: #333333;
        }

        .container {
            max-width: 650px;
            margin: 20px auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #0F9D91;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
            font-family: inherit;
        }

        button {
            margin-top: 22px;
            padding: 12px 22px;
            background: #0F9D91;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
        }

        .message {
            color: #c0392b;
            margin-top: 12px;
        }

        .back {
            color: #0F9D91;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back" href="staff_list.php">← Back to Staff List</a>

    <h2>Edit Office Staff</h2>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Staff Name</label>
        <input type="text" name="staff_name"
            value="<?php echo htmlspecialchars($staff['staff_name']); ?>" required>

        <label>Designation</label>
        <input type="text" name="designation"
            value="<?php echo htmlspecialchars($staff['designation']); ?>">

        <label>Contact Number</label>
        <input type="text" name="contact_number"
            value="<?php echo htmlspecialchars($staff['contact_number']); ?>" required>

        <label>Email</label>
        <input type="email" name="email"
            value="<?php echo htmlspecialchars($staff['email']); ?>">

        <label>Joining Date</label>
        <input type="date" name="joining_date"
            value="<?php echo htmlspecialchars($staff['joining_date']); ?>">

        <label>Status</label>
        <select name="status" required>
            <option value="Active" <?php if ($staff['status'] == 'Active') echo 'selected'; ?>>Active</option>
            <option value="Inactive" <?php if ($staff['status'] == 'Inactive') echo 'selected'; ?>>Inactive</option>
        </select>

        <button type="submit">Update Staff</button>

    </form>
</div>
</body>
</html>