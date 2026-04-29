<?php
session_start();
include("db.php");

// Check if user is logged in
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user'){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Handle booking cancellation
if(isset($_GET['cancel'])){
    $booking_id = (int)$_GET['cancel'];

    // Delete booking
    mysqli_query($conn, "DELETE FROM bookings WHERE id='$booking_id' AND user_id='{$user['id']}'");
    mysqli_query($conn, "INSERT INTO system_logs (user, action) VALUES ('{$user['name']}', 'Cancelled booking ID: $booking_id')");
    $message = "Booking cancelled successfully!";
}

// Fetch user bookings
$bookings = mysqli_query($conn, "
    SELECT b.id as booking_id, e.title, e.description, e.price, b.booking_date
    FROM bookings b
    JOIN events e ON b.event_id = e.id
    WHERE b.user_id = '{$user['id']}'
    ORDER BY b.booking_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>
<meta charset="utf-8">
<style>
body { margin:0; font-family:Arial; background: linear-gradient(to right,#0A4D68,#088395); color:white; }
.topbar { background: orange; padding:15px; text-align:center; font-size:24px; font-weight:bold; }
.wrap { display:flex; }
.sidebar {
    width:220px; background:#808588; min-height:100vh; padding-top:20px;
}
.sidebar a {
    display:block; color:white; text-decoration:none; padding:12px 20px; margin-bottom:5px; border-radius:6px;
}
.sidebar a:hover { background: linear-gradient(to right,#0A4D68,#088395); }
.main { flex:1; padding:20px; }
.card { background: rgba(255,255,255,0.1); padding:20px; border-radius:10px; margin-bottom:20px; }
table { width:100%; border-collapse: collapse; margin-top:10px; }
th, td { padding:10px; border-bottom:1px solid rgba(255,255,255,0.3); text-align:left; }
th { background: rgba(255,165,0,0.3); }
.btn { padding:6px 10px; background:red; color:white; border-radius:6px; text-decoration:none; }
.btn:hover { background:#ff6b6b; }
.message { background: rgba(0,0,0,0.3); padding:10px; margin-bottom:15px; border-left:4px solid green; border-radius:5px; font-weight:bold; }
</style>
</head>
<body>

<div class="topbar">My Bookings</div>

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
            <h2>My Bookings</h2>
            <?php if(mysqli_num_rows($bookings) > 0): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Booked At</th>
                    <th>Action</th>
                </tr>
                <?php while($b = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                    <td><?=$b['booking_id']?></td>
                    <td><?=htmlspecialchars($b['title'])?></td>
                    <td><?=htmlspecialchars($b['description'])?></td>
                    <td>Rs <?=number_format($b['price'],2)?></td>
                    <td><?=$b['booking_date']?></td>
                    <td>
                        <a class="btn" href="?cancel=<?=$b['booking_id']?>"
                           onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            <?php else: ?>
                <p>You have no bookings yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
