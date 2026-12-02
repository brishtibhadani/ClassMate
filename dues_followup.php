<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dues Follow-up</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4FAF9;
            font-family: 'Poppins', sans-serif;
        }

        .followup-card {
            background: #FFFFFF;
            max-width: 650px;
            margin: 35px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .followup-card h2 {
            color: #123B3A;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333333;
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
            padding: 13px 25px;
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

<div class="followup-card">

    <h2>Dues Follow-up Form</h2>

    <form>

        <div class="form-group">
            <label>Student Name</label>
            <input type="text" placeholder="Enter Student Name">
        </div>

        <div class="form-group">
            <label>Pending Amount</label>
            <input type="number" step="0.01"
                   placeholder="Enter Pending Amount">
        </div>

        <div class="form-group">
            <label>Follow-up Date</label>
            <input type="date">
        </div>

        <div class="form-group">
            <label>Follow-up Status</label>
            <select>
                <option value="">Select Status</option>
                <option>Pending</option>
                <option>Contacted</option>
                <option>Paid</option>
            </select>
        </div>

        <div class="form-group">
            <label>Remarks / Notes</label>
            <textarea rows="4"
                placeholder="Enter follow-up remarks"></textarea>
        </div>

        <button type="button" class="save-btn">
            Save Follow-up
        </button>

    </form>

</div>

</body>
</html>