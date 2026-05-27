<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("db.php");

if (isset($_POST['register'])) {
$department = $_POST['department'];
    $name = $_POST['name'] ?? '';
    // $email = $_POST['email'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    // $role = $_POST['role'] ?? '';
    $role = strtolower(trim($_POST['role'] ?? ''));
    $roll_no = $_POST['roll_no'] ?? ''; // ✅ already from form

    // 🔹 Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 🔹 Insert into users table
    $sql = "INSERT INTO users (name, email, password, role , roll_no ) 
            VALUES ('$name', '$email', '$hashed_password', '$role', '$roll_no')";

    if ($conn->query($sql) === TRUE) {

        // ✅ Get inserted user ID
        $user_id = $conn->insert_id;

        // 🔹 If STUDENT → insert roll_no
        if ($role == 'student') {

            // ❗ Check if roll number is empty
            if (empty($roll_no)) {
                echo " Roll Number is required for students!";
                exit();
            }

            $conn->query("INSERT INTO students (name ,user_id, roll_no , department)
                          VALUES ('$name', '$user_id', '$roll_no', '$department')");
        }

        // 🔹 If TEACHER → no roll_no needed
        elseif ($role == 'teacher') {

            $conn->query("INSERT INTO teachers (user_id , name)
                          VALUES ('$user_id', '$name')");
        }
    
        echo "✅ Registered Successfully!";

    } else {
        echo "❌ Error: " . $conn->error;
    }
//     var_dump($_POST);
// exit();
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Register</h2>

<form method="POST">
    Name:
    <input type="text" name="name" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    Role:
    <select name="role">
        <option value="student">Student</option>
        <option value="teacher">Teacher</option>
    </select><br><br>

    Roll No (only for student):
    <input type="number" name="roll_no"><br><br>
    <label>Department</label>
<select name="department" required>
  <option value="">Select Department</option>
  <option value="CSE">CSE</option>
  <option value="IT">IT</option>
  <option value="ECE">ECE</option>
  <option value="ME">Mechanical</option>
  <option value="CE">Civil</option>
  <option value="MAC">MAC</option>
  <option value="AI">AI</option>
  <option value="Ch">Chemical</option>
  <option value="E">Electronics</option>

</select>
<br><br>

    <input type="submit" name="register" value="Register">
</form>

<br>
<a href="login.php">Go to Login</a>
</div>