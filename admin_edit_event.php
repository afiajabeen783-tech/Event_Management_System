<?php
session_start();
include 'db.php'; // Correct inclusion for XAMPP

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Fetch event data using prepared statement
$stmt_select = mysqli_prepare($conn, "SELECT id, title, description, event_date, price FROM events WHERE id = ?");
mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$res = mysqli_stmt_get_result($stmt_select);

if (!$event = mysqli_fetch_assoc($res)) {
    echo "Event not found";
    exit;
}
mysqli_stmt_close($stmt_select);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = $_POST['price'];
    $date = mysqli_real_escape_string($conn, $_POST['event_date']);

    // Input validation
    if (empty($title) || empty($desc) || empty($date) || !is_numeric($price)) {
        $msg = "Please fill all fields correctly.";
    } elseif (!DateTime::createFromFormat('Y-m-d', $date)) {
        $msg = "Invalid event date format. Please use YYYY-MM-DD.";
    } else {
        $price = floatval($price);

        // Update event data using prepared statement
        $stmt_update = mysqli_prepare($conn, "UPDATE events SET title=?, description=?, price=?, event_date=? WHERE id=?");
        mysqli_stmt_bind_param($stmt_update, "ssdsi", $title, $desc, $price, $date, $id);

        if (mysqli_stmt_execute($stmt_update)) {
            // Log action using prepared statement
            $user_name = $_SESSION['user']['name'];
            $log_action = "Edited event: " . $title;
            $stmt_log = mysqli_prepare($conn, "INSERT INTO system_logs (user, action) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt_log, "ss", $user_name, $log_action);
            mysqli_stmt_execute($stmt_log);
            mysqli_stmt_close($stmt_log);

            $msg = "Event updated successfully!";
            header("Refresh:2; url=admin_manage_events.php"); // redirect after 2 seconds
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt_update);
    }
    // Re-fetch event data to display updated values if no redirect
    $stmt_select = mysqli_prepare($conn, "SELECT id, title, description, event_date, price FROM events WHERE id = ?");
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $res = mysqli_stmt_get_result($stmt_select);
    $event = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt_select);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Event</title>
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
    background:#808588;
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

/* Main content */
.main {
    flex:1;
    padding:20px;
}

/* Card */
.card {
    background: rgba(255,255,255,0.1);
    padding:20px;
    border-radius:10px;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
}

/* Inputs */
input, textarea {
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #fff;
    background: rgba(255,255,255,0.05);
    color:white;
    box-sizing:border-box;
}

/* Placeholder text */
input::placeholder, textarea::placeholder {
    color:#ffffff;
}

/* Button */
button {
    padding:12px;
    border:none;
    border-radius:8px;
    background: orange;
    color:white;
    font-size:16px;
    cursor:pointer;
    margin-top:10px;
    width:100%;
}

button:hover {
    background:#ff6b6b;
}

/* Message */
.message {
    text-align:center;
    font-weight:bold;
    margin-bottom:10px;
    color:#00ff00;
}
</style>
</head>
<body>

<div class="topbar">Admin Dashboard - Edit Event</div>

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
        <div class="card">
            <h2>Edit Event</h2>
            <?php if($msg) echo "<div class='message'>$msg</div>"; ?>
            <form method="POST">
                <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>

                <label for="description">Description:</label>
                <textarea name="description" required><?php echo htmlspecialchars($event['description']); ?></textarea>

                <label for="price">Price:</label>
                <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($event['price']); ?>" required>

                <label for="event_date">Event Date:</label>
                <input type="date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" required>

                <button type="submit">Save</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
