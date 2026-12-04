<?php
require_once "../config/database.php";

// Filters
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';
$category_id = $_GET['category_id'] ?? '';

// Category List
$category_sql = "SELECT * FROM expense_categories ORDER BY category_name";
$category_result = mysqli_query($conn, $category_sql);

// Expense Report Query
$sql = "SELECT e.*, c.category_name
        FROM expenses e
        LEFT JOIN expense_categories c
        ON e.expense_category_id = c.expense_category_id
        WHERE 1=1";

$params = [];
$types = "";

if (!empty($from_date)) {
    $sql .= " AND e.expense_date >= ?";
    $params[] = $from_date;
    $types .= "s";
}

if (!empty($to_date)) {
    $sql .= " AND e.expense_date <= ?";
    $params[] = $to_date;
    $types .= "s";
}

if (!empty($category_id)) {
    $sql .= " AND e.expense_category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

$sql .= " ORDER BY e.expense_date DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total_expense = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Expense Report</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #F4FAF9;
    color: #333333;
    margin: 0;
    padding: 30px;
}

.report-container {
    max-width: 1100px;
    margin: 20px auto;
    background: #FFFFFF;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #0F9D91;
    margin-bottom: 25px;
}

.filter-form {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    align-items: end;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 11px;
    border: 1px solid #cccccc;
    border-radius: 7px;
    box-sizing: border-box;
}

button {
    background: #0F9D91;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 7px;
    cursor: pointer;
    font-weight: 600;
}

button:hover {
    background: #123B3A;
}

.table-wrapper {
    overflow-x: auto;
    margin-top: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #123B3A;
    color: white;
    padding: 13px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #dddddd;
    text-align: center;
}

.total-box {
    margin-top: 20px;
    padding: 17px;
    background: #F4FAF9;
    border-left: 5px solid #0F9D91;
    font-size: 19px;
    font-weight: bold;
    text-align: right;
}

@media(max-width:700px) {
    .filter-form {
        grid-template-columns: 1fr;
    }

    body {
        padding: 10px;
    }

    .report-container {
        padding: 18px;
    }
}
</style>
</head>

<body>

<div class="report-container">

<h2>Expense Report</h2>

<form method="GET" class="filter-form">

    <div class="form-group">
        <label>From Date</label>
        <input type="date" name="from_date"
        value="<?php echo htmlspecialchars($from_date); ?>">
    </div>

    <div class="form-group">
        <label>To Date</label>
        <input type="date" name="to_date"
        value="<?php echo htmlspecialchars($to_date); ?>">
    </div>

    <div class="form-group">
        <label>Expense Category</label>
        <select name="category_id">
            <option value="">All Categories</option>

            <?php while($cat = mysqli_fetch_assoc($category_result)) { ?>
                <option value="<?php echo $cat['expense_category_id']; ?>"
                <?php echo ($category_id == $cat['expense_category_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
            <?php } ?>

        </select>
    </div>

    <div>
        <button type="submit">Generate Report</button>
    </div>

</form>

<div class="table-wrapper">

<table>
<thead>
<tr>
    <th>Expense ID</th>
    <th>Category</th>
    <th>Description</th>
    <th>Date</th>
    <th>Payment Mode</th>
    <th>Amount</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($result) > 0) { ?>

    <?php while($row = mysqli_fetch_assoc($result)) {
        $total_expense += (float)$row['amount'];
    ?>

    <tr>
        <td><?php echo $row['expense_id']; ?></td>
        <td><?php echo htmlspecialchars($row['category_name'] ?? 'N/A'); ?></td>
        <td><?php echo htmlspecialchars($row['description'] ?? '-'); ?></td>
        <td><?php echo htmlspecialchars($row['expense_date']); ?></td>
        <td><?php echo htmlspecialchars($row['payment_mode'] ?? '-'); ?></td>
        <td>₹<?php echo number_format((float)$row['amount'], 2); ?></td>
    </tr>

    <?php } ?>

<?php } else { ?>

    <tr>
        <td colspan="6">No Expense Records Found</td>
    </tr>

<?php } ?>

</tbody>
</table>

</div>

<div class="total-box">
    Total Expense: ₹<?php echo number_format($total_expense, 2); ?>
</div>

</div>

</body>
</html>