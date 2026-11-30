<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_code = trim($_POST['course_code']);
    $course_name = trim($_POST['course_name']);
    $duration = trim($_POST['duration']);
    $fees = $_POST['fees'];
    $course_description = trim($_POST['course_description']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO courses 
        (course_code, course_name, duration, fees, course_description, status) 
        VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssdss", $course_code, $course_name, $duration, $fees, $course_description, $status);

    if ($stmt->execute()) {
        $message = "Course added successfully!";
    } else {
        $message = "Error adding course: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course - ClassMate</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #F4FAF9;
    color: #333333;
}

.container {
    max-width: 650px;
    margin: 40px auto;
    background: #FFFFFF;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #123B3A;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-top: 15px;
    font-weight: 600;
    color: #333333;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border: 1px solid #D5E5E3;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    outline: none;
}

input:focus, select:focus, textarea:focus {
    border-color: #0F9D91;
    box-shadow: 0 0 0 2px rgba(15,157,145,0.12);
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 25px;
    border: none;
    background: #0F9D91;
    color: white;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #123B3A;
}

.message {
    text-align: center;
    color: #0F9D91;
    font-weight: bold;
    margin-bottom: 15px;
}

.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    text-decoration: none;
    color: #0F9D91;
    font-weight: 500;
}

.back:hover {
    color: #123B3A;
}

@media (max-width: 600px) {
    .container {
        margin: 20px;
        padding: 20px;
    }
}
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Course</h2>

    <?php if ($message != ""): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Course Code</label>
        <input type="text" name="course_code" required>

        <label>Course Name</label>
        <input type="text" name="course_name" required>

        <label>Duration</label>
        <input type="text" name="duration" placeholder="e.g. 6 Months" required>

        <label>Fees (₹)</label>
        <input type="number" name="fees" step="0.01" min="0" required>

        <label>Course Description</label>
        <textarea name="course_description" rows="4"></textarea>

        <label>Status</label>
        <select name="status" required>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>

        <button type="submit">Add Course</button>
    </form>

    <a class="back" href="../index.php">Back to Dashboard</a>
</div>

</body>
</html>