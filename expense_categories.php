<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Categories</title>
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

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            color: #333333;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
        }

        .save-btn {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 7px;
            cursor: pointer;
        }

        .category-table {
            width: 100%;
            border-collapse: collapse;
        }

        .category-table th {
            background: #123B3A;
            color: white;
            padding: 13px;
            text-align: left;
        }

        .category-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        .category-table tr:hover {
            background: #F4FAF9;
        }
    </style>
</head>

<body>

<div class="expense-container">

    <div class="expense-card">
        <h2>Expense Categories</h2>

        <div class="form-group">
            <label>Category Name</label>
            <input type="text"
                   placeholder="Enter Expense Category">
        </div>

        <button type="button" class="save-btn">
            Add Category
        </button>
    </div>

    <div class="expense-card">
        <h2>Category List</h2>

        <table class="category-table">
            <thead>
                <tr>
                    <th>Category ID</th>
                    <th>Category Name</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="3" style="text-align:center;">
                        Expense categories will be displayed here.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>