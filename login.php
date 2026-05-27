<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

// Get role from URL (teacher/student)
$role = strtolower($_POST['role'] ?? '');

if (isset($_POST['login'])) {

    // $email = $_POST['email'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check user with role
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND LOWER(role)=?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {

            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = strtolower(trim($user['role']));
            $_SESSION['user_id'] = $user['id'];

            
            if ($_SESSION['role'] == 'student') {

                $user_id = $user['id'];

                $result2 = $conn->query("SELECT roll_no FROM students WHERE user_id='$user_id'");

                if ($result2 && $result2->num_rows > 0) {
                    $student = $result2->fetch_assoc();
                    $_SESSION['roll_no'] = $student['roll_no'];
                } else {
                    $error = "Student record not found!";
                }
            }

        
            if ($_SESSION['role'] == 'teacher') {
                header("Location: teacher_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit();

        } else {
            $error = "Invalid Password!";
        }

    } else {
        $error = "User not found or wrong role!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(to right, #2b7bff, #00c6ff);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: #fff;
            padding: 40px;
            height: 500px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2b7bff;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .error {
            color: red;
        }

        a {
            display: block;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2><?php echo ucfirst($role); ?> Login</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <br><br>
        <input type="password" name="password" placeholder="Enter Password" required>
        <br><br>
        <select name="role" required>
  <option value="student">Student</option>
  <option value="teacher">Teacher</option>
</select>
        <br><br>
        <button type="submit" name="login">Login</button>
    </form>

    <br>
    <a href="register.php">Create Account</a>

</div>

</body>
</html>