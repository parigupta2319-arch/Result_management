<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(to right, #2b7bff, #00c6ff);
        }

        .container {
            width: 350px;
            margin: 100px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 20px;
        }

        a {
            display: block;
            text-decoration: none;
            background: #2b7bff;
            color: white;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            transition: 0.3s;
        }

        a:hover {
            background: #1a5edb;
        }

        .logout {
            background: #ff4d4d;
        }

        .logout:hover {
            background: #cc0000;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>👨‍🏫 Teacher Panel</h2>

    <a href="add_student.php">➕ Add Student</a>
    <br>
    <a href="add_marks.php">📝 Add Marks</a>
    <br>
    <a href="view_all_results.php">📊 View All Results</a>
    <br>
    <a href="logout.php" class="logout">🚪 Logout</a>

</div>

</body>
</html>