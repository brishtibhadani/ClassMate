<?php
session_start();
require_once "../config/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection Report</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4FAF9;
            font-family: Poppins, sans-serif;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #123B3A;
            margin-bottom: 25px;
        }

        .filter-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #333333;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 12px 25px;
            margin-top: 22px;
            border-radius: 6px;
            cursor: pointer;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        .report-table th {
            background: #123B3A;
            color: white;
            padding: 13px;
        }

        .report-table td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        .empty-message {
            color: #777;
            padding: 25px !important;
        }

        @media(max-width: 600px) {
            .filter-section {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 18px;
            }

            .report-table {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Collection Report</h2>

    <form method="GET">

        <div class="filter-section">

            <div>
                <label>From Date</label>
                <input type="date" name="from_date">
            </div>

            <div>
                <label>To Date</label>
                <input type="date" name="to_date">
            </div>

            <div>
                <label>Course</label>

                <select name="course_id">
                    <option value="">All Courses</option>

                    <?php
                    $course_query = mysqli_query(
                        $conn,
                        "SELECT course_id, course_name FROM courses ORDER BY course_name"
                    );

                    while ($course = mysqli_fetch_assoc($course_query)) {
                    ?>
                        <option value="<?php echo $course['course_id']; ?>">
                            <?php echo htmlspecialchars($course['course_name']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div>
                <label>Collection Type</label>
                <select name="collection_type">
                    <option value="">All Collections</option>
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Cheque">Cheque</option>
                </select>
            </div>

        </div>

        <button type="submit" disabled>
            Generate Report
        </button>

    </form>

    <table class="report-table">

        <thead>
            <tr>
                <th>Student Name</th>
                <th>Course</th>
                <th>Collection Date</th>
                <th>Payment Mode</th>
                <th>Amount</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td colspan="5" class="empty-message">
                    Collection Report Will Appear Here
                </td>
            </tr>
        </tbody>

    </table>

</div>

</body>
</html>