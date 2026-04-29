<?php
session_start();
include 'db.php'; // Correct inclusion, same folder as other admin files

// Access control
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Add Event form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    if (!empty($title) && !empty($description) && !empty($event_date) && is_numeric($price)) {
        // Validate date format
        if (!DateTime::createFromFormat('Y-m-d', $event_date)) {
            $msg = "Invalid event date format. Please use YYYY-MM-DD.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO events (title, description, event_date, price) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssd", $title, $description, $event_date, $price);
            
            if (mysqli_stmt_execute($stmt)) {
                $msg = "Event added successfully!";
            } else {
                $msg = "Error adding event: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $msg = "Please fill all fields correctly.";
    }
}

// Fetch all events
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Events</title>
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
}

/* Add Event Form */
.add-event-form {
    margin-bottom: 20px;
}

.add-event-form .form-row {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.add-event-form input, 
.add-event-form textarea, 
.add-event-form button {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: none;
    background: rgba(255,255,255,0.1);
    color: white;
    font-size: 16px;
    box-sizing: border-box;
}

.add-event-form textarea {
    resize: vertical;
}

.add-event-form input::placeholder,
.add-event-form textarea::placeholder {
    color: rgba(255,255,255,0.7);
}

.add-event-form button {
    background: orange;
    cursor: pointer;
    transition: 0.3s;
}

.add-event-form button:hover {
    background:#ff6b6b;
}

/* Table */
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

/* Buttons */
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

/* Message */
.msg {
    padding:10px;
    background: rgba(0,0,0,0.2);
    margin-bottom:15px;
    border-radius:6px;
}
</style>
</head>
<body>

<div class="topbar">Admin Dashboard - Events Management</div>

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
            <h2>Add New Event</h2>

            <?php if(isset($msg)): ?>
                <div class="msg"><?=htmlspecialchars($msg)?></div>
            <?php endif; ?>

            <!-- Add Event Form -->
            <form action="" method="post" class="add-event-form">
                <div class="form-row">
                    <input type="text" name="title" placeholder="Event Title" required>
                    <textarea name="description" placeholder="Event Description" rows="4"></textarea>
                    <input type="date" name="event_date" required>
                    <input type="number" name="price" placeholder="Price" step="0.01" required>
                    <button type="submit">Add Event</button>
                </div>
            </form>

            <hr style="border:1px solid rgba(255,255,255,0.3); margin:15px 0;">

            <h2>All Events</h2>
            <table>
                <tr><th>ID</th><th>Title</th><th>Description</th><th>Date</th><th>Price</th><th>Actions</th></tr>
                <?php while($e = mysqli_fetch_assoc($events)): ?>
                <tr>
                    <td><?=$e['id']?></td>
                    <td><?php echo htmlspecialchars($e['title']); ?></td>
                    <td><?php echo htmlspecialchars($e['description']); ?></td>
                    <td><?php echo htmlspecialchars($e['event_date']); ?></td>
                    <td><?php echo htmlspecialchars($e['price']); ?></td>
                    <td>
                        <a class="btn" href="admin_edit_event.php?id=<?=$e['id']?>">Edit</a>
                        <a class="btn" href="admin_delete_event.php?id=<?=$e['id']?>" onclick="return confirm('Delete event?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
