<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Check if student is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

// Debug (optional)
// echo "Page loaded successfully";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    Student Dashboard
</div>

<div class="container">
    
    <h2>Welcome Student 🎓</h2>
    <br>

    <p>You can view your academic result below:</p>
    <br>

    <!-- View Result Button -->
    <a href="view_result.php" style="font-size: 18px;">📊 View Result</a>

    <br><br>

    <!-- Logout Button -->
    <a href="logout.php" style="font-size: 18px;">🚪 Logout</a>

</div>

</body>
</html>