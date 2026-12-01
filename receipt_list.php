<?php
session_start();
include '../config/database.php';

$search = "";

$sql = "SELECT fc.receipt_number, fc.payment_amount,
               fc.payment_date, fc.payment_mode,
               s.student_name,
               fi.installment_name
        FROM fee_collections fc
        JOIN students s ON fc.student_id = s.student_id
        JOIN fee_installments fi ON fc.installment_id = fi.installment_id";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];

    $sql .= " WHERE fc.receipt_number LIKE ?
              OR s.student_name LIKE ?";

    $stmt = $conn->prepare($sql);
    $search_value = "%" . $search . "%";
    $stmt->bind_param("ss", $search_value, $search_value);
    $stmt->execute();
    $result = $stmt->get_result();

} else {
    $sql .= " ORDER BY fc.fee_collection_id DESC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt List</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="main-content">

    <div class="page-header">
        <h2>Receipt List</h2>
        <p>View and search student fee receipts</p>
    </div>

    <div class="content-box">

        <form method="GET">
            <div class="form-group">
                <label>Search Receipt</label>
                <input type="text" name="search"
                       placeholder="Enter receipt number or student name"
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <button type="submit">Search</button>
            <a href="receipt_list.php">Clear</a>
        </form>

        <h3>All Receipts</h3>

        <table>
            <tr>
                <th>Receipt Number</th>
                <th>Student Name</th>
                <th>Installment</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Payment Mode</th>
                <th>Action</th>
            </tr>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['receipt_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['installment_name']); ?></td>
                        <td>₹<?php echo htmlspecialchars($row['payment_amount']); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_mode']); ?></td>
                        <td>
                            <a href="receipt.php?receipt_number=<?php echo urlencode($row['receipt_number']); ?>">
                                View Receipt
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7">No receipts found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>
</div>

</body>
</html>