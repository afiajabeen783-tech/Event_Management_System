<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Fetch stats for user
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM bookings WHERE user_id=".$user['id']))['c'];
$total_events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM events"))['c'];
$total_spent = mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(SUM(e.price),0) as s FROM bookings b JOIN events e ON b.event_id=e.id WHERE b.user_id=".$user['id']))['s'];

// Fetch user's bookings for table
$bookings = mysqli_query($conn, "SELECT b.*, e.title as event_title, e.price
    FROM bookings b
    JOIN events e ON b.event_id=e.id
    WHERE b.user_id=".$user['id']."
    ORDER BY b.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<meta charset="utf-8">
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #0A4D68, #088395);
    color:white;
}

/* Top bar */
.topbar {
    background: orange;
    padding: 15px 20px;
    color: white;
    font-size: 24px;
    font-weight: bold;
    text-align: center;
}

/* Wrap sidebar + main */
.wrap {
    display:flex;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #808588;
    min-height: calc(100vh - 60px);
    color: white;
    padding-top:20px;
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
    background: linear-gradient(to right, #0A4D68, #088395);
}

/* Main content */
.main {
    flex:1;
    padding:20px;
}

/* Stats cards */
.stats {
    display:flex;
    gap:12px;
    margin-bottom:20px;
    flex-wrap: wrap;
}

.stat {
    flex:1;
    background: rgba(255,255,255,0.1);
    padding:20px;
    border-radius:10px;
    text-align:center;
    color:white;
    font-weight:bold;
    position: relative;
}

.stat span {
    display:block;
    font-size:22px;
    margin-top:8px;
}

.stat .btn-detail {
    display:block;
    margin-top:12px;
    padding:6px 10px;
    background: orange;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.stat .btn-detail:hover {
    background:#ff6b6b;
}

/* Bookings table */
table {
    width:100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.1);
    border-radius:8px;
    overflow:hidden;
    margin-top:20px;
}

th, td {
    padding:10px;
    color:white;
    border-bottom:1px solid rgba(255,255,255,0.3);
    text-align:left;
}

th {
    background: rgba(255,165,0,0.3);
}
</style>
</head>
<body>

<div class="topbar">User Dashboard</div>

<div class="wrap">
    <div class="sidebar">
        <a href="user_dashboard.php">Dashboard</a>
        <a href="user_view_event.php">View Events</a>
        <a href="user_bookings.php">My Bookings</a>
        <a href="user_profile.php">Profile Management</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="stats">
            <div class="stat">
                Total Events<span><?=$total_events?></span>
                <a href="user_view_event.php" class="btn-detail">View Events</a>
            </div>
            <div class="stat">
                My Bookings<span><?=$total_bookings?></span>
                <a href="user_bookings.php" class="btn-detail">View Bookings</a>
            </div>
            <div class="stat">
                Total Spent<span>Rs <?=number_format($total_spent,2)?></span>
            </div>
        </div>

        <h3>My Bookings</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Event</th>
                <th>Price</th>
                <th>Booked At</th>
            </tr>
            <?php while($b = mysqli_fetch_assoc($bookings)): ?>
            <tr>
                <td><?=$b['id']?></td>
                <td><?=htmlspecialchars($b['event_title'])?></td>
                <td>Rs <?=number_format($b['price'],2)?></td>
                <td><?=$b['booking_date']?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>
