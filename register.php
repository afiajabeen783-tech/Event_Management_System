<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            background: linear-gradient(to right, #0A4D68, #088395);
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Container for the form */
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            text-align: center;
            color: white;
            width: 350px;
        }

        h2 {
            margin-bottom: 25px;
            font-size: 32px;
            color: orange;
        }

        input {
            padding: 12px;
            width: 100%;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #333;
            font-size: 16px;
        }

        button {
            padding: 12px 25px;
            width: 100%;
            margin-top: 15px;
            background: orange;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
        }

        button:hover {
            background: #ff6b6b;
        }

        p.success {
            margin-top: 15px;
            font-size: 16px;
            color: #ffff66;
        }

        a {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>User Registration</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>

    <?php
    if(isset($_POST['register'])){
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users(name, email, password, role) VALUES(?, ?, ?, 'user')");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        echo "<p class='success'>Registration Successful! <a href='login.php'>Login Now</a></p>";
    }
    ?>
</div>

</body>
</html>
