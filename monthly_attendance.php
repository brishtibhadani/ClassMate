<?php
session_start();
require_once "../config/database.php";

$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

$sql = "SELECT sa.attendance_id, s.staff_name,
               sa.attendance_date, sa.attendance_status, sa.remarks
        FROM staff_attendance sa
        INNER JOIN staff s ON sa.staff_id = s.staff_id
        WHERE MONTH(sa.attendance_date) = ?
        AND YEAR(sa.attendance_date) = ?
        ORDER BY sa.attendance_date DESC, s.staff_name ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $month, $year);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Staff Attendance</title>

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
            max-width: 1100px;
            margin: auto;
            background: #FFFFFF;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #0F9D91;
        }

        .filter {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        select, button {
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-family: inherit;
        }

        button {
            background: #0F9D91;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #123B3A;
            color: white;
        }

        tr:hover {
            background: #F4FAF9;
        }

        .back {
            color: #0F9D91;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="../index.php">← Back to Dashboard</a>

    <h2>Monthly Staff Attendance</h2>
    <p>View staff attendance month-wise.</p>

    <form method="GET" class="filter">

        <select name="month">
            <?php
            for ($m = 1; $m <= 12; $m++) {
                $selected = ((int)$month === $m) ? "selected" : "";
                echo "<option value='$m' $selected>" . date('F', mktime(0, 0, 0, $m, 1)) . "</option>";
            }
            ?>
        </select>

        <select name="year">
            <?php
            $currentYear = (int)date('Y');
            for ($y = $currentYear - 2; $y <= $currentYear + 1; $y++) {
                $selected = ((int)$year === $y) ? "selected" : "";
                echo "<option value='$y' $selected>$y</option>";
            }
            ?>
        </select>

        <button type="submit">Filter Attendance</button>

    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Staff Name</th>
                <th>Attendance Date</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>
        </thead>

        <tbody>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['attendance_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['staff_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['attendance_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['attendance_status']); ?></td>
                    <td><?php echo htmlspecialchars($row['remarks'] ?? ''); ?></td>
                </tr>
            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="5" class="empty">No attendance records found for this month.</td>
            </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</body>
</html>