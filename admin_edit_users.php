<?php
session_start();
include 'db.php'; // DB connection

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get user ID from URL
if(!isset($_GET['id'])){
    header("Location: admin_manage_users.php");
    exit;
}

$user_id = intval($_GET['id']);

// Fetch user details
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id' AND role='user'");
if(mysqli_num_rows($user_query) == 0){
    header("Location: admin_manage_users.php");
    exit;
}

$user = mysqli_fetch_assoc($user_query);
$message = '';
$redirect = false;

// Handle form submission
if(isset($_POST['update_user'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if new email already exists for another user
    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND id!='$user_id'");
    if(mysqli_num_rows($check) > 0){
        $message = "Error: Email already exists!";
    } else {
        $update = mysqli_query($conn, "UPDATE users SET name='$name', email='$email', password='$password' WHERE id='$user_id'");
        if($update){
            $message = "User updated successfully! Redirecting...";
            $redirect = true; // set redirect flag
        } else {
            $message = "Error: ".mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #0A4D68, #088395);
    color:white;
}
.topbar {
    background: orange;
    padding: 15px 20px;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
}
.wrap {
    display:flex;
}
.sidebar {
    width: 220px;
    background: #808588;
    padding:20px;
    min-height: calc(100vh - 60px);
}
.sidebar a {
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    margin-bottom:5px;
    border-radius:6px;
}
.sidebar a:hover {
    background:linear-gradient(to right, #0A4D68, #088395);
}
.main { flex:1; padding:20px; }
.form-container {
    width: 400px;
    margin: 50px auto;
    background: rgba(255,255,255,0.1);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}
input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #fff;
    background: rgba(255,255,255,0.05);
    color: white;
    box-sizing: border-box;
    text-align: left;
}
input::placeholder { color: #ffffff; }
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: orange;
    color: white;
    font-size: 16px;
    cursor: pointer;
}
button:hover { background: #ff6b6b; }
.message {
    color:#00ff00;
    text-align:center;
    font-weight:bold;
}
</style>

<?php if($redirect): ?>
<script>
// Redirect after 2 seconds
setTimeout(function(){
    window.location.href = 'admin_manage_users.php';
}, 2000);
</script>
<?php endif; ?>
</head>
<body>

<div class="topbar">Admin Dashboard - Edit User</div>

<div class="wrap">
    <div class="sidebar">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_manage_users.php">User Management</a>
        <a href="admin_manage_events.php">Events Management</a>
        <a href="admin_bookings.php">Bookings</a>
        <a href="admin_system_logs.php">System Logs</a>
        <a href="admin_import_export.php">Import / Export SQL</a>
       <a href="admin_index_management.php">Index Management</a>
    </div>

    <div class="main">
        <div class="form-container">
            <h2 style="text-align:center;margin-bottom:15px;">Edit User</h2>
            <?php if($message) echo "<p class='message'>$message</p>"; ?>
            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" value="<?=htmlspecialchars($user['name'])?>" required>
                <input type="email" name="email" placeholder="Email" value="<?=htmlspecialchars($user['email'])?>" required>
                <input type="text" name="password" placeholder="Password" value="<?=htmlspecialchars($user['password'])?>" required>
                <button type="submit" name="update_user">Update User</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
