<?php
session_start();
include("db.php");

//  Get roll number
$roll = $_SESSION['roll_no'] ?? '';

if (empty($roll)) {
    die("Roll number not found!");
}

//  Initialize
$total = 0;
$count = 0;

//  Fetch data
// $result = $conn->query("SELECT * FROM marks WHERE roll_no='$roll'");
$result = $conn->query("
    SELECT subjects.subject_name, marks.marks 
    FROM marks
    JOIN subjects ON marks.subject_id = subjects.id
    WHERE marks.roll_no='$roll'
");
// var_dump($_SESSION['roll_no']);
// exit();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="navbar">Student Result</div>

<div class="container">

<h2>Your Marksheet</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Subject</th>
    <th>Marks</th>
</tr>

<?php
if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "<tr>
                
                <td>{$row['subject_name']}</td>
                <td>{$row['marks']}</td>
              </tr>";

        $total += $row['marks'];
        $count++;
    }

} else {
    echo "<tr><td colspan='2'>No marks found</td></tr>";
}

//  Calculate
$maxMarks = $count * 20;

// Percentage
$percentage = $maxMarks > 0 ? ($total / $maxMarks) * 100 : 0;

// Grade
if ($percentage >= 80) $grade = "A";
elseif ($percentage >= 60) $grade = "B";
elseif ($percentage >= 40) $grade = "C";
else $grade = "Fail";
?> 
<h3>Total: <?php echo $total; ?></h3>
<h3>Percentage: <?php echo round($percentage,2); ?>%</h3>
<h3>Grade: <?php echo $grade; ?></h3>


<br>

<a href="logout.php">Logout</a>

</div>

</body>
</html>