<?php
require_once "../config/database.php";

$sql = "SELECT DISTINCT designation FROM staff 
        WHERE designation IS NOT NULL AND designation != '' 
        ORDER BY designation ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Designations | ClassMate</title>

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
    max-width: 950px;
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
    color: #777;
    margin-bottom: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 15px;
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

.badge {
    display: inline-block;
    background: #E0F5F2;
    color: #0F9D91;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #777;
}

@media(max-width:600px) {
    body {
        padding: 15px;
    }

    .card {
        padding: 18px;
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

        <h1>Designations</h1>

        <p class="subtitle">
            Staff designation records in ClassMate
        </p>

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Designation</th>
                </tr>
            </thead>

            <tbody>

            <?php
            if ($result && mysqli_num_rows($result) > 0) {

                $count = 1;

                while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <tr>
                    <td><?php echo $count++; ?></td>

                    <td>
                        <span class="badge">
                            <?php echo htmlspecialchars($row['designation']); ?>
                        </span>
                    </td>
                </tr>

            <?php
                }

            } else {
            ?>

                <tr>
                    <td colspan="2" class="empty">
                        No designations found.
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>