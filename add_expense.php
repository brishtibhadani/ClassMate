<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Expense</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4FAF9;
            font-family: 'Poppins', sans-serif;
        }

        .expense-form-container {
            padding: 30px;
        }

        .expense-form-card {
            max-width: 700px;
            margin: 20px auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .expense-form-card h2 {
            color: #123B3A;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #333333;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            box-sizing: border-box;
            font-family: inherit;
        }

        .form-group textarea {
            resize: vertical;
        }

        .save-btn {
            background: #0F9D91;
            color: white;
            border: none;
            padding: 13px 28px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .save-btn:hover {
            background: #123B3A;
        }
    </style>
</head>

<body>

<div class="expense-form-container">

    <div class="expense-form-card">

        <h2>Add New Expense</h2>

        <form>

            <div class="form-group">
                <label>Expense Category</label>
                <select>
                    <option value="">Select Category</option>
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea rows="3"
                    placeholder="Enter Expense Description"></textarea>
            </div>

            <div class="form-group">
                <label>Expense Amount</label>
                <input type="number" step="0.01"
                    placeholder="Enter Amount">
            </div>

            <div class="form-group">
                <label>Expense Date</label>
                <input type="date">
            </div>

            <div class="form-group">
                <label>Payment Mode</label>
                <select>
                    <option value="">Select Payment Mode</option>
                    <option>Cash</option>
                    <option>UPI</option>
                    <option>Bank Transfer</option>
                    <option>Cheque</option>
                </select>
            </div>

            <button type="button" class="save-btn">
                Save Expense
            </button>

        </form>

    </div>

</div>

</body>
</html>