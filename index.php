<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Event Management System</title>
    <style>
        body {
            background: linear-gradient(to right, #0A4D68, #088395);
            font-family: Arial, sans-serif;
            text-align: center;
            color: white;
            padding-top: 120px;
        }
        h1 {
            color: orange;
            font-size: 50px;
            margin-bottom: 10px;
        }

       

        p {
            font-size: 20px;
            max-width: 700px;
            margin: 10px auto;
            line-height: 1.6;
        }

        /* Buttons */
        .btn {
            padding: 12px 30px;
            margin: 20px;
            background: orange;
            color: white;
            font-size: 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn:hover {
            background: #ff6b6b;
        }
    </style>
</head>
<body>
<div>
<h1>EVENT MANAGEMENT SYSTEM</h1>



<!-- Paragraph under yellow heading -->
<p>
Welcome to our Event Management System — a platform designed to make managing, organizing, 
and tracking your events easier, faster, and smarter.
</p>

<!-- Buttons -->
<a href="login.php"><button class="btn">Login</button></a>
<a href="register.php"><button class="btn">Register</button></a>
    </div>
</body>
</html>
