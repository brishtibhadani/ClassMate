<?php
session_start();
require_once "../config/database.php";

$report_result = null;
$date_error = false;

if (isset($_GET['from_date'], $_GET['to_date'])) {
    if ($_GET['from_date'] > $_GET['to_date']) {
        $date_error = true;
    }
}

if (
    isset($_GET['from_date'], $_GET['to_date']) &&
    !empty($_GET['from_date']) &&
    !empty($_GET['to_date']) &&
    $_GET['from_date'] <= $_GET['to_date']
) {

    $from_date = $_GET['from_date'];
    $to_date = $_GET['to_date'];
    $course_id = $_GET['course_id'] ?? '';
    $collection_type = $_GET['collection_type'] ?? '';

    $sql = "SELECT
                s.student_name,
                c.course_name,
                fc.payment_date,
                fc.payment_mode,
                fc.payment_amount
            FROM fee_collections fc
            INNER JOIN students s
                ON fc.student_id = s.student_id
            INNER JOIN courses c
                ON s.course_id = c.course_id
            WHERE fc.payment_date BETWEEN ? AND ?";

    $params = [$from_date, $to_date];
    $types = "ss";

    if (!empty($course_id)) {
        $sql .= " AND s.course_id = ?";
        $params[] = $course_id;
        $types .= "i";
    }

    if (!empty($collection_type)) {
        $sql .= " AND fc.payment_mode = ?";
        $params[] = $collection_type;
        $types .= "s";
    }

    $sql .= " ORDER BY fc.payment_date DESC";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);

    $report_result = mysqli_stmt_get_result($stmt);
    if (isset($_GET['export']) && $_GET['export'] == 'csv') {

    header('Content-Type: text/csv; charset=utf-8');

    header('Content-Disposition: attachment; filename=collection_report.csv');

    $output = fopen('php://output', 'w');

    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, [
        'Student Name',
        'Course',
        'Collection Date',
        'Payment Mode',
        'Amount'
    ]);

    while ($row = mysqli_fetch_assoc($report_result)) {

        fputcsv($output, [
            $row['student_name'],
            $row['course_name'],
            $row['payment_date'],
            $row['payment_mode'],
            $row['payment_amount']
        ]);
    }

    fclose($output);
    exit;
    }
}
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

        .export-buttons
        {
            display: flex;
             gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .export-buttons button
        {
            margin-top: 0;
            background: #0F9D91;
            padding: 12px 22px;
            border-radius: 8px;
            font-family: Poppins, sans-serif;
            font-weight: 500;
        }

        .export-buttons button:hover 
        {
            background: #123B3A;
        }

        label 
        {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #333333;
        }

        input, select 
        {
             width: 100%;
             padding: 12px;
            border: 1px solid #D5E5E3;
            border-radius: 8px;
            box-sizing: border-box;
             font-family: Poppins, sans-serif;
            font-size: 14px;
             background: #FFFFFF;
        }

        input:focus, select:focus 
        {
            outline: none;
            border-color: #0F9D91;
            box-shadow: 0 0 0 2px rgba(15,157,145,0.12);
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

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .report-table {
            width: 100%;
            min-width: 600px;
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
        @media print {
    body {
        background: #FFFFFF;
        padding: 0;
    }

    .container {
        box-shadow: none;
        max-width: 100%;
        padding: 10px;
    }

    form,
    .export-buttons {
        display: none;
    }

    .report-table {
        min-width: 100%;
        font-size: 12px;
    }

    .report-table th {
        background: #123B3A !important;
        color: white !important;
        print-color-adjust: exact;
    }
    .export-btn {
    display: inline-block;
    background: #0F9D91;
    color: white;
    padding: 12px 22px;
    border-radius: 8px;
    text-decoration: none;
    font-family: Poppins, sans-serif;
    font-weight: 500;
    }

    .export-btn:hover {
    background: #123B3A;
    }
 }

    </style>

    
</head>

<body>

<div class="container">

    <h2>Collection Report</h2>
    <?php if ($date_error) { ?>
    <p style="color:red; text-align:center;">
        To Date cannot be earlier than From Date.
    </p>
    <?php } ?>

    <form method="GET">

        <div class="filter-section">

            <div>
                <label>From Date</label>
                      <input type="date" name="from_date"
                    value="<?php echo htmlspecialchars($_GET['from_date'] ?? ''); ?>" required>      
            </div>

            <div>
                <label>To Date</label>
                <input type="date" name="to_date"
                    value="<?php echo htmlspecialchars($_GET['to_date'] ?? ''); ?>" required>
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
                        <option value="<?php echo $course['course_id']; ?>"
                        <?php echo (($_GET['course_id'] ?? '') == $course['course_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($course['course_name']); ?>
                    </option>
                        <?php } ?>

                </select>
            </div>

            <div>
                <label>Collection Type</label>
                <select name="collection_type">
                    <option value="">All Collections</option>
                    <option value="Cash" <?php echo (($_GET['collection_type'] ?? '') == 'Cash') ? 'selected' : ''; ?>>Cash</option>

                    <option value="UPI" <?php echo (($_GET['collection_type'] ?? '') == 'UPI') ? 'selected' : ''; ?>>UPI</option>

                    <option value="Bank Transfer" <?php echo (($_GET['collection_type'] ?? '') == 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>

                    <option value="Cheque" <?php echo (($_GET['collection_type'] ?? '') == 'Cheque') ? 'selected' : ''; ?>>Cheque</option>
                </select>
            </div>

        </div>

        <button type="submit">
            Generate Report
        </button>

</form>

    <div class="export-buttons">
    <a href="?<?php echo htmlspecialchars(http_build_query(array_merge($_GET, ['export' => 'csv']))); ?>"
            class="export-btn">
    Export CSV
    </a>
    <button type="button" onclick="window.print()">
    Print Report
    </button>
    </div>

    <div class="table-responsive">    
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
            <?php if ($report_result && mysqli_num_rows($report_result) > 0) { ?>

    <?php while ($row = mysqli_fetch_assoc($report_result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['course_name']); ?></td>
            <td><?php echo htmlspecialchars($row['payment_date']); ?></td>
            <td><?php echo htmlspecialchars($row['payment_mode']); ?></td>
            <td>₹<?php echo number_format($row['payment_amount'], 2); ?></td>
        </tr>
    <?php } ?>

<?php } elseif ($report_result !== null) { ?>

    <tr>
        <td colspan="5" class="empty-message">
            No Collection Records Found
        </td>
    </tr>

<?php } else { ?>

    <tr>
        <td colspan="5" class="empty-message">
            Select filters and generate report
        </td>
    </tr>

<?php } ?>
        </tbody>

    </table>
    </div>  

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const fromDate = document.querySelector('input[name="from_date"]');
    const toDate = document.querySelector('input[name="to_date"]');

    fromDate.addEventListener('change', function () {
        toDate.min = this.value;

        if (toDate.value && toDate.value < this.value) {
            toDate.value = "";
        }
    });

    toDate.addEventListener('change', function () {
        if (this.value < fromDate.value) {
            alert("To Date cannot be earlier than From Date");
            this.value = "";
        }
    });

});
</script>

</body>
</html>