<?php
session_start();
require_once "../config/database.php";

$sql = "SELECT * FROM staff ORDER BY staff_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff List - ClassMate</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #176b65;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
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
            background: #176b65;
            color: white;
        }

        tr:hover {
            background: #f1f7f6;
        }

        .status {
            color: #176b65;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #176b65;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="../index.php">← Back to Dashboard</a>

    <h1>Staff List</h1>
    <p class="subtitle">ClassMate Management System - Staff Records</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Staff Name</th>
                <th>Designation</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Joining Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['staff_id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row['staff_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['designation']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['contact_number']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['joining_date']); ?>
                    </td>

                    <td class="status">
                        <?php echo htmlspecialchars($row['status']); ?>
                    </td>
                    <td>
                        <a href="edit_staff.php?id=<?php echo $row['staff_id']; ?>">Edit</a>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="7">No staff records found.</td>
            </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</body>
</html>