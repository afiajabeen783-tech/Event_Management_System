<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$message = '';

// Fetch user data
$stmt = mysqli_prepare($conn, "SELECT name, email, password FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $name, $email, $hashed_password);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Handle profile update
if (isset($_POST['update_profile'])) {
    $new_name = mysqli_real_escape_string($conn, $_POST['name']);
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);

    $update_stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ? WHERE id = ?");
    mysqli_stmt_bind_param($update_stmt, "ssi", $new_name, $new_email, $user_id);

    if (mysqli_stmt_execute($update_stmt)) {
        $_SESSION['user']['name'] = $new_name;
        $_SESSION['user']['email'] = $new_email;
        $message = "Profile updated successfully!";
    } else {
        $message = "Error updating profile: " . mysqli_error($conn);
    }
    mysqli_stmt_close($update_stmt);
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!password_verify($current_password, $hashed_password)) {
        $message = "Current password does not match.";
    } elseif ($new_password !== $confirm_password) {
        $message = "New password and confirm password do not match.";
    } else {
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_pass_stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($update_pass_stmt, "si", $new_hashed_password, $user_id);

        if (mysqli_stmt_execute($update_pass_stmt)) {
            $message = "Password changed successfully!";
            // Update the stored hashed password for subsequent checks in the same session
            $hashed_password = $new_hashed_password;
        } else {
            $message = "Error changing password: " . mysqli_error($conn);
        }
        mysqli_stmt_close($update_pass_stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #0A4D68, #088395);
            color: white;
        }
        .topbar {
            background: orange;
            padding: 15px 20px;
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
        }
        .wrap {
            display: flex;
        }
        .sidebar {
            width: 220px;
            background: #808588;
            min-height: calc(100vh - 60px);
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            margin-bottom: 5px;
            border-radius: 6px;
        }
        .sidebar a:hover {
            background: linear-gradient(to right, #0A4D68, #088395);
        }
        .main {
            flex: 1;
            padding: 20px;
        }
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            max-width: 600px;
            margin: 20px auto;
        }
        h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: orange;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: calc(100% - 24px); /* Account for padding */
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #555;
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
            font-size: 16px;
        }
        .form-group input[type="submit"] {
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
        .form-group input[type="submit"]:hover {
            background: #ff6b6b;
        }
        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .message.success {
            background-color: #4CAF50;
            color: white;
        }
        .message.error {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>

<div class="topbar">Event Management System</div>

<div class="wrap">
    <div class="sidebar">
        <a href="user_dashboard.php">Dashboard</a>
        <a href="user_view_event.php">View Events</a>
        <a href="user_bookings.php">My Bookings</a>
        <a href="user_profile.php">Profile Management</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="container">
            <h2>Manage Your Profile</h2>
            <?php if ($message): ?>
                <p class="message <?php echo strpos($message, 'success') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </p>
            <?php endif; ?>

            <h3>Update Basic Information</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="form-group">
                    <input type="submit" name="update_profile" value="Update Profile">
                </div>
            </form>

            <h3>Change Password</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="current_password">Current Password:</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <div class="form-group">
                    <input type="submit" name="change_password" value="Change Password">
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>