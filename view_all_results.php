<?php
session_start();
include("db.php");

// Only teacher can access
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'teacher') {
    header("Location: login.php");
    exit();
}

// $result = $conn->query("SELECT * FROM marks");
$result = $conn->query("
SELECT 
    students.name,
    marks.roll_no,
    subjects.subject_name,
    marks.marks
FROM marks
JOIN students ON marks.roll_no = students.roll_no
JOIN subjects ON marks.subject_id = subjects.id
ORDER BY students.name
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Results</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th {
            background: #4facfe;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        tr:hover {
            background: #ddd;
        }

        .back-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            text-align: center;
            padding: 10px;
            background: #4facfe;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #00c6ff;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>All Student Results</h2>

    <table>
       <tr>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Subject</th>
    <th>Marks</th>
</tr>

        <?php
        while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['roll_no']}</td>
            <td>{$row['subject_name']}</td>
            <td>{$row['marks']}</td>
          </tr>";
}
        ?>
    </table>

    <a href="teacher_dashboard.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>