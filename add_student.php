<?php
session_start();
include("db.php"); // 

// Insert data
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $department = $_POST['department']; // 
    $roll = $_POST['roll'];
    $sql_user = "INSERT INTO users (name , roll_no)
                 VALUES ('$name', '$roll')";

    if ($conn->query($sql_user) === TRUE) {
        $user_id = $conn->insert_id;
        $sql = "INSERT INTO students (name, department, roll_no, user_id)
                VALUES ('$name', '$department', '$roll', '$user_id')";

        if ($conn->query($sql) === TRUE) {
            echo "Student added successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #43cea2, #185a9d);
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

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background: #43cea2;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background: #36b18d;
        }

        a {
            display: block;
            text-align: center;
            text-decoration: none;
            margin-top: 10px;
            color: #185a9d;
            font-weight: bold;
        }

        a:hover {
            color: #000;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Add Student</h2>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Department:</label>
        <input type="text" name="department" required>

        <label>Roll No:</label>
        <input type="number" name="roll" required>

        <input type="submit" name="submit" value="Add Student">
    </form>

    <a href="teacher_dashboard.php">Back to Home</a>
</div>

</body>
</html>