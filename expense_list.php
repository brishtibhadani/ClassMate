<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense List</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4FAF9;
            font-family: 'Poppins', sans-serif;
        }

        .expense-container {
            padding: 30px;
        }

        .expense-card {
            background: #FFFFFF;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        h2 {
            color: #123B3A;
            margin-bottom: 22px;
        }

        .filter-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filter-row input,
        .filter-row select {
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            flex: 1;
            min-width: 150px;
        }

        .search-btn {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 7px;
            cursor: pointer;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .expense-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .expense-table th {
            background: #123B3A;
            color: white;
            padding: 14px;
            text-align: left;
        }

        .expense-table td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            color: #333333;
        }

        .expense-table tr:hover {
            background: #F4FAF9;
        }
    </style>
</head>

<body>

<div class="expense-container">

    <div class="expense-card">
        <h2>Expense List</h2>

        <div class="filter-row">
            <input type="date" aria-label="From Date">
            <input type="date" aria-label="To Date">

            <select>
                <option value="">All Categories</option>
            </select>

            <button type="button" class="search-btn">
                Search
            </button>
        </div>
    </div>

    <div class="expense-card">
        <h2>All Expenses</h2>

        <div class="table-wrapper">
            <table class="expense-table">
                <thead>
                    <tr>
                        <th>Expense ID</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Expense Date</th>
                        <th>Payment Mode</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Expense records will be displayed here.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>