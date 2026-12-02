<?php

require_once "includes/access.php";
checkLogin();

require_once "config/database.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClassMate Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Class<span>Mate</span></h2>

    <p>MAIN MENU</p>

    <ul>
    <li><a href="index.php">Dashboard</a></li>

    <li class="dropdown">
        <a href="#">Academic ▼</a>
        <ul class="submenu">
            <li><a href="admin/add_course.php">Add Course</a></li>
            <li><a href="admin/course_fees.php">Course Fees</a></li>
        </ul>
    </li>

    <li class="dropdown">
        <a href="#">Finance ▼</a>
        <ul class="submenu">
            <li><a href="fee_collection/fee_collection.php">Fee Collection</a></li>
            <li><a href="fee_collection/installment_form.php">Installments</a></li>
            <li><a href="fee_collection/pending_fees.php">Pending Fees</a></li>
            <li><a href="fee_collection/dues_followup.php">Dues Follow-up</a></li>
            <li><a href="fee_collection/receipt.php">Receipt</a></li>
            <li><a href="fee_collection/receipt_list.php">Receipt List</a></li>
            <li><a href="expenses/expense_categories.php">Expense Categories</a></li>
            <li><a href="expenses/add_expense.php">Add Expense</a></li>
            <li><a href="expenses/expense_list.php">Expense List</a></li>
        </ul>
    </li>

    <li class="dropdown">
        <a href="#">Staff ▼</a>
        <ul class="submenu">
            <li><a href="admin/designations.php">Designations</a></li>
            <li><a href="admin/office_staff.php">Office Staff</a></li>
            <li><a href="admin/staff_list.php">Staff List</a></li>
            <li><a href="admin/support_staff.php">Support Staff</a></li>
        </ul>
    </li>

    <li><a href="#">Reports</a></li>
    <li><a href="#">Settings</a></li>
</ul>
</div>



<div class="main-content">

    <div class="navbar">
        <h3>ClassMate / Workspace</h3>
        <span><?php echo $roles[$_SESSION['role_id']] ?? 'User'; ?></span>
    </div>

    <div class="page-header">
        <h2>Dashboard</h2>
        <p>Welcome to ClassMate Management System</p>
    </div>

    <div class="dashboard-cards">

        <div class="stat-card">
            <h4>Total Students</h4>
            <h2>0</h2>
        </div>

        <div class="stat-card">
            <h4>Total Courses</h4>
            <h2>0</h2>
        </div>

        <div class="stat-card">
            <h4>Total Batches</h4>
            <h2>0</h2>
        </div>

        <div class="stat-card">
            <h4>Teachers / Staff</h4>
            <h2>0</h2>
        </div>

</div>

    <div class="content-box">
        <h3>Recent Activity</h3>

        <table>
            <thead>
                <tr>
                    <th>Activity</th>
                    <th>Module</th>
                    <th>Date</th>
                    <th>Updated By</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>New Inquiry</td>
                    <td>Academic</td>
                    <td>-</td>
                    <td>Admin</td>
                    <td>New</td>
                </tr>

                <tr>
                    <td>Fee Received</td>
                    <td>Finance</td>
                    <td>-</td>
                    <td>Admin</td>
                    <td>Recorded</td>
                </tr>

                <tr>
                    <td>Batch Updated</td>
                    <td>Academic</td>
                    <td>-</td>
                    <td>Admin</td>
                    <td>Done</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>