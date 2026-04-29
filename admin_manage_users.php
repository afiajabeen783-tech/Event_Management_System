<?php
session_start();
include 'db.php'; // DB connection

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle add user
$message = '';
if(isset($_POST['add_user'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO users(name,email,password,role) VALUES('$name','$email','$password','user')";
    if(mysqli_query($conn,$query)){
        $message = "User added successfully!";
    }else{
        $message = "Error: ".mysqli_error($conn);
    }
}

// Fetch all users except admin
$users = mysqli_query($conn,"SELECT * FROM users WHERE role='user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #0A4D68, #088395);
    color:white;
}

/* Topbar */
.topbar {
    background: orange;
    padding: 15px 20px;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
}

/* Wrap sidebar + main */
.wrap {
    display:flex;
}

/* Sidebar */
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
    background:linear-gradient(to right, #0A4D68, #088395);;
}

/* Main content */
.main {
    flex:1;
    padding:20px;
}

/* Form container - square/box in center */
.form-container {
    width: 400px;
    margin: 0 auto 30px auto; /* center horizontally */
    background: rgba(255,255,255,0.1);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Inputs */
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

/* Placeholder text white */
input::placeholder {
    color: #ffffff;
}

/* Button */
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

button:hover {
    background: #ff6b6b;
}

/* Table */
.card {
    background: rgba(255,255,255,0.1);
    padding:20px;
    border-radius:10px;
}

table {
    width:100%;
    border-collapse: collapse;
    margin-top:15px;
}

th, td {
    padding:10px;
    border-bottom:1px solid rgba(255,255,255,0.3);
}

th {
    background: rgba(255,165,0,0.3);
}

.btn {
    padding:6px 10px;
    border-radius:6px;
    text-decoration:none;
    background: orange;
    color:white;
    margin-right:5px;
}

.btn:hover {
    background:#ff6b6b;
}

.btn-danger {
    background:red;
}

.btn-danger:hover {
    background:#ff4c4c;
}

.message {
    color:#00ff00;
    text-align:center;
    font-weight:bold;
}
</style>
</head>
<body>

<div class="topbar">Admin Dashboard - User Management</div>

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

        <!-- Add user form -->
        <div class="form-container">
            <h2 style="text-align:center;margin-bottom:15px;">Add New User</h2>
            <?php if($message) echo "<p class='message'>$message</p>"; ?>
            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="password" placeholder="Password" required>
                <button type="submit" name="add_user">Add User</button>
            </form>
        </div>

        <!-- Users table -->
        <div class="card">
            <h2>All Users</h2>
            <table>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
                <?php while($u = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?=$u['id']?></td>
                    <td><?=htmlspecialchars($u['name'])?></td>
                    <td><?=htmlspecialchars($u['email'])?></td>
                    <td>
                        <a class="btn" href="admin_edit_users.php?id=<?=$u['id']?>">Edit</a>
                        <a class="btn btn-danger" href="admin_delete_users.php?id=<?=$u['id']?>" onclick="return confirm('Delete user?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </div>
</div>

</body>
</html>
