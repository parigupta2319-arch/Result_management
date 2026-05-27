<!DOCTYPE html>
<html>
<head>
    <title>Result Management System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
        }

        .navbar {
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .container {
            width: 400px;
            margin: 100px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0px 0px 20px rgba(0,0,0,0.2);
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
        }

        a {
            display: block;
            text-decoration: none;
            background: #667eea;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-size: 18px;
            margin: 10px 0;
            transition: 0.3s;
        }

        a:hover {
            background: #5a67d8;
            transform: scale(1.05);
        }
    </style>
</head>

<body>

<div class="navbar">
    Result Management System
</div>

<div class="container">
    <h2>Select Portal</h2>

    <a href="login.php?role=student">Student Login</a>
<br>
    <a href="login.php?role=teacher">Teacher Login</a>
</div>

</body>
</html>