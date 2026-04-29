<?php
session_start();
include "db.php";

// Check if user is logged in
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user'){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Handle booking action
if(isset($_GET['book'])){
    $event_id = (int)$_GET['book'];
    $user_id = $user['id'];

    // Check if already booked
    $check = mysqli_query($conn, "SELECT * FROM bookings WHERE user_id='$user_id' AND event_id='$event_id'");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO bookings (user_id, event_id, booking_date) VALUES ('$user_id','$event_id', NOW())");
        mysqli_query($conn, "INSERT INTO system_logs (user, action) VALUES ('{$user['name']}', 'User booked event ID: $event_id')");
        $message = "Event successfully booked!";
    } else {
        $message = "You have already booked this event.";
    }
}

// Fetch all events
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Events</title>
<meta charset="utf-8">
<style>
body { margin:0; font-family:Arial; background: linear-gradient(to right,#0A4D68,#088395); color:white; }

/* Topbar */
.topbar { background: orange; padding:15px; text-align:center; font-size:24px; font-weight:bold; }

/* Wrap */
.wrap { display:flex; }

/* Sidebar */
.sidebar {
    width:220px; background:#808588; min-height:100vh; padding-top:20px;
}
.sidebar a {
    display:block; color:white; text-decoration:none; padding:12px 20px; margin-bottom:5px; border-radius:6px;
}
.sidebar a:hover { background: linear-gradient(to right,#0A4D68,#088395); }

/* Main content */
.main { flex:1; padding:20px; }

/* Card */
.card { background: rgba(255,255,255,0.1); padding:20px; border-radius:10px; margin-bottom:20px; }

/* Table */
table { width:100%; border-collapse: collapse; margin-top:15px; }
th, td { padding:10px; border-bottom:1px solid rgba(255,255,255,0.3); text-align:left; }
th { background: rgba(255,165,0,0.3); }

/* Button */
.btn { padding:6px 12px; background:orange; color:white; border-radius:6px; text-decoration:none; }
.btn:hover { background:#ff6b6b; }

/* Message */
.message { background: rgba(0,0,0,0.3); padding:10px; margin-bottom:15px; border-left:4px solid green; border-radius:5px; font-weight:bold; }
</style>
</head>
<body>

<div class="topbar">Available Events</div>

<div class="wrap">
    <div class="sidebar">
        <a href="user_dashboard.php">Dashboard</a>
        <a href="user_view_event.php">View Events</a>
        <a href="user_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <?php if(isset($message)) echo "<div class='message'>$message</div>"; ?>

        <div class="card">
            <h2>All Events</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
                <?php while($e = mysqli_fetch_assoc($events)): ?>
                <tr>
                    <td><?=$e['id']?></td>
                    <td><?=htmlspecialchars($e['title'])?></td>
                    <td><?=htmlspecialchars($e['description'])?></td>
                    <td>Rs <?=number_format($e['price'],2)?></td>
                    <td><?=$e['event_date']?></td>
                    <td>
                        <a class="btn" href="?book=<?=$e['id']?>">Book</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
