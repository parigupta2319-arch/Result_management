<?php
include("db.php");

if (isset($_POST['submit'])) {

    // Get values from form
    // $roll_no = trim($_POST['roll_no']);
    $roll_no = $_POST['roll_no'] ?? '';
    $subject_name = trim($_POST['subject']);
    $marks = $_POST['marks'];

    //  Get subject_id from subjects table
    $res = $conn->query("SELECT id FROM subjects WHERE subject_name='$subject_name'");

    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $subject_id = $row['id'];
    } else {
        die("❌ Subject not found!");
    }

    //  Insert marks
    $sql = "INSERT INTO marks (roll_no, subject_id, marks)
            VALUES ('$roll_no', '$subject_id', '$marks')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Marks added successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Marks</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background: #667eea;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background: #5a67d8;
        }

        a {
            display: block;
            text-align: center;
            text-decoration: none;
            margin-top: 10px;
            color: #667eea;
            font-weight: bold;
        }

        a:hover {
            color: #333;
        }

        .message {
            text-align: center;
            color: green;
            font-weight: bold;
        }

        .error {
            text-align: center;
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Add Marks</h2>

    <form method="POST">
        <label>Roll No:</label>
        <input type="number" name="roll" required>

        <label>Subject:</label>
        <select name="subject">
            <option>DBMS</option>
            <option>Number Theory & cryptography</option>
            <option>Software Computing</option>
            <option>Data Science</option>
            <option>Vector Transform</option>
            <option>Project management</option>
        </select>

        <label>Marks:</label>
        <input type="number" name="marks" required>

        <input type="submit" name="submit" value="Add Marks">
    </form>

    <a href="teacher_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>