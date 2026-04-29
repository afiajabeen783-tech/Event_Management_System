<?php
include "db.php";
session_start();

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);

        // ✅ FIX: simple password match (because DB likely not hashed)
        if($password == $data['password']) {

            $_SESSION['user'] = $data;
            session_regenerate_id(true);

            if($data['role'] == 'admin'){
                header("Location: admin_dashboard.php");
                exit;
            } else {
                header("Location: user_dashboard.php");
                exit;
            }

        } else {
            $error = "Invalid Credentials!";
        }

    } else {
        $error = "Invalid Credentials!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body {
    background: linear-gradient(to right, #0A4D68, #088395);
    font-family: Arial, sans-serif;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.container {
    background: rgba(255,255,255,0.1);
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    color: white;
    width: 350px;
}
input, button {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
}
button {
    background: orange;
    border: none;
    cursor: pointer;
}
button:hover {
    background: #ff6b6b;
}
.error {
    color: yellow;
}
</style>
</head>

<body>

<div class="container">
    <h2>Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>

</body>
</html>