<?php
require_once "../config/database.php";

$sql = "SELECT course_id, course_code, course_name, duration, fees, status 
        FROM courses ORDER BY course_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Course Fee Structure | ClassMate</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    font-family: 'Poppins', sans-serif;
    background: #F4FAF9;
    color: #333333;
}

.container {
    max-width: 1100px;
    margin: auto;
}

.card {
    background: #FFFFFF;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
}

.back {
    display: inline-block;
    margin-bottom: 20px;
    text-decoration: none;
    color: #0F9D91;
    font-weight: 500;
}

h1 {
    color: #123B3A;
    margin-bottom: 8px;
}

.subtitle {
    color: #777777;
    margin-bottom: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #E5EEEE;
}

th {
    background: #123B3A;
    color: white;
}

tr:hover {
    background: #F4FAF9;
}

.fee {
    color: #0F9D91;
    font-weight: 600;
}

.status {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    background: #E0F5F2;
    color: #0F9D91;
    font-size: 13px;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #777777;
}

@media(max-width:700px) {
    body {
        padding: 15px;
    }

    .card {
        padding: 18px;
        overflow-x: auto;
    }

    th, td {
        padding: 10px;
        font-size: 13px;
    }
}
</style>
</head>

<body>

<div class="container">

    <a class="back" href="../index.php">← Back to Dashboard</a>

    <div class="card">

        <h1>Course Fee Structure</h1>

        <p class="subtitle">
            Course-wise fee details in ClassMate
        </p>

        <table>

            <thead>
                <tr>
                    <th>Course ID</th>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Duration</th>
                    <th>Fees (₹)</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['course_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['course_code']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['course_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['duration']); ?>
                        </td>

                        <td class="fee">
                            <?php
                            echo $row['fees'] !== null
                                ? '₹ ' . number_format((float)$row['fees'], 2)
                                : 'Not Set';
                            ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6" class="empty">
                        No courses found.
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>