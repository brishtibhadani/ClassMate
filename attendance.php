<?php
session_start();
require_once "../config/database.php";

$message = "";

// Fetch staff records
$staff_sql = "SELECT staff_id, staff_name FROM staff ORDER BY staff_name ASC";
$staff_result = mysqli_query($conn, $staff_sql);

// Save attendance
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staff_id = (int) $_POST['staff_id'];
    $attendance_date = $_POST['attendance_date'];
    $attendance_status = $_POST['attendance_status'];
    $remarks = trim($_POST['remarks']);

    $check = mysqli_prepare($conn, "SELECT attendance_id FROM staff_attendance WHERE staff_id = ? AND attendance_date = ?");
    mysqli_stmt_bind_param($check, "is", $staff_id, $attendance_date);
    mysqli_stmt_execute($check);
    $check_result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($check_result) > 0) {
        $message = "Attendance already marked for this staff member on this date.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO staff_attendance (staff_id, attendance_date, attendance_status, remarks) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $staff_id, $attendance_date, $attendance_status, $remarks);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Staff attendance saved successfully!";
        } else {
            $message = "Error saving attendance.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Attendance</title>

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

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
            font-family: inherit;
        }

        textarea {
            resize: vertical;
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
            padding: 10px;
            background: #F4FAF9;
            border-radius: 7px;
            color: #123B3A;
        }

        .back {
            color: #0F9D91;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="../index.php">← Back to Dashboard</a>

    <h2>Staff Attendance Form</h2>
    <p>Mark daily attendance of office staff.</p>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Staff Name</label>
        <select name="staff_id" required>
            <option value="">Select Staff</option>

            <?php while ($row = mysqli_fetch_assoc($staff_result)) { ?>
                <option value="<?php echo $row['staff_id']; ?>">
                    <?php echo htmlspecialchars($row['staff_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Attendance Date</label>
        <input type="date" name="attendance_date" required>

        <label>Attendance Status</label>
        <select name="attendance_status" required>
            <option value="">Select Status</option>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Half Day">Half Day</option>
            <option value="Leave">Leave</option>
        </select>

        <label>Remarks</label>
        <textarea name="remarks" rows="3" placeholder="Enter remarks (optional)"></textarea>

        <button type="submit">Save Attendance</button>

    </form>

</div>

</body>
</html>