<?php
session_start();
include 'db.php'; // Ensure db.php is correct

if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){
    header("Location: login.php"); exit;
}

$tables = ['users','events','bookings','system_logs'];

$msg = "";        // Create index message
$drop_msg = "";   // Drop index message

/*------------------------------------
  AJAX: Fetch Columns
------------------------------------*/
if (isset($_GET['get_columns'])){
    $table = $_GET['get_columns'];
    $cols = [];
    if (in_array($table,$tables)){
        $res = mysqli_query($conn,"SHOW COLUMNS FROM `$table`");
        while ($c = mysqli_fetch_assoc($res)) $cols[] = $c['Field'];
    }
    echo json_encode($cols); exit;
}

/*------------------------------------
  CREATE INDEX
------------------------------------*/
if (isset($_POST['create_index'])){
    $table = $_POST['table_name'];
    $column = $_POST['column_name'];
    $index_name = "idx_" . $table . "_" . $column;

    $check = mysqli_query($conn, "SHOW INDEX FROM `$table` WHERE Key_name='$index_name'");
    if (mysqli_num_rows($check) > 0){
        $msg = "⚠ Index already exists!";
    } else {
        mysqli_query($conn, "CREATE INDEX `$index_name` ON `$table`(`$column`)");
        $msg = "✅ Index created successfully!";
        mysqli_query($conn,"INSERT INTO system_logs (user,action) VALUES ('{$_SESSION['user']['name']}','Created index $index_name')");
    }
}

/*------------------------------------
  DROP INDEX
------------------------------------*/
if (isset($_GET['drop'])){
    $table = $_GET['table'];
    $index = $_GET['index'];
    mysqli_query($conn, "DROP INDEX `$index` ON `$table`");
    mysqli_query($conn,"INSERT INTO system_logs (user,action) VALUES ('{$_SESSION['user']['name']}','Dropped index $index')");
    $drop_msg = "❌ Index dropped: $index";
    header("Location: admin_index_management.php?drop_msg=" . urlencode($drop_msg));
    exit;
}

/*------------------------------------
  FETCH INDEXES
------------------------------------*/
$indexes = [];
foreach($tables as $tbl){
    $res = mysqli_query($conn, "SHOW INDEXES FROM `$tbl`");
    while ($i = mysqli_fetch_assoc($res)){
        if ($i['Key_name']==="PRIMARY" || str_starts_with($i['Key_name'],"idx_")){
            $indexes[] = $i;
        }
    }
}

// Capture drop message from GET
if (isset($_GET['drop_msg'])) $drop_msg = $_GET['drop_msg'];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Index Management</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(to right,#0A4D68,#088395);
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
    background: linear-gradient(to right, #0A4D68, #088395);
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
    margin-bottom:20px;
}

/* Form */
.card form select, .card form button {
    padding:10px;
    margin-top:10px;
    border-radius:6px;
    border:none;
}

.card form select {
    width:48%;
    margin-right:4%;
}

.card form button {
    width:100%;
    background: orange;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.card form button:hover {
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
    color:white;
}

th {
    background: rgba(255,165,0,0.3);
}

/* Drop Button */
.drop-btn {
    padding:6px 10px;
    border-radius:6px;
    background:#ff6b6b;
    color:white;
    text-decoration:none;
}

.drop-btn:hover { background:#ff3b3b; }

/* Lock */
.lock {
    color: #ffdf00;
    font-weight:bold;
}

/* Message */
.msg {
    padding:10px;
    background: rgba(0,0,0,0.2);
    margin-bottom:15px;
    border-radius:6px;
}
</style>
<script>
function loadColumns(){
    let table = document.getElementById("tableSelect").value;
    fetch("admin_index_management.php?get_columns="+table)
    .then(res=>res.json())
    .then(data=>{
        let colSelect = document.getElementById("columnSelect");
        colSelect.innerHTML="";
        data.forEach(c=>{
            colSelect.innerHTML += `<option value="${c}">${c}</option>`;
        });
    });
}
</script>
</head>
<body>

<div class="topbar">Admin Dashboard - Index Management</div>

<div class="wrap">
    <div class="sidebar">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="admin_manage_users.php">User Management</a>
        <a href="admin_manage_events.php">Events</a>
        <a href="admin_bookings.php">Bookings</a>
        <a href="admin_system_logs.php">System Logs</a>
        <a href="admin_import_export.php">Import / Export SQL</a>
        <a href="admin_index_management.php">Index Management</a>
        
    </div>

    <div class="main">

        <?php if($msg) echo "<div class='msg'>$msg</div>"; ?>
        <?php if($drop_msg) echo "<div class='msg'>$drop_msg</div>"; ?>

        <div class="card">
            <h2>Create Index</h2>
            <form method="POST">
                <select id="tableSelect" name="table_name" onchange="loadColumns()" required>
                    <option value="">Select Table</option>
                    <?php foreach($tables as $t) echo "<option>$t</option>"; ?>
                </select>

                <select id="columnSelect" name="column_name" required>
                    <option>Select Column</option>
                </select>

                <button type="submit" name="create_index">Create Index</button>
            </form>
        </div>

        <div class="card">
            <h2>Existing Indexes</h2>
            <table>
                <tr>
                    <th>Table</th>
                    <th>Index Name</th>
                    <th>Column</th>
                    <th>Action</th>
                </tr>
                <?php foreach($indexes as $i): ?>
                    <tr>
                        <td><?=$i['Table']?></td>
                        <td><?=$i['Key_name']?></td>
                        <td><?=$i['Column_name']?></td>
                        <td>
                            <?php if($i['Key_name']=="PRIMARY"): ?>
                                <span class="lock">🔒 Primary Key</span>
                            <?php else: ?>
                                <a class="drop-btn" href="?drop=1&table=<?=$i['Table']?>&index=<?=$i['Key_name']?>"
                                   onclick="return confirm('Drop this index?')">Drop</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

    </div>
</div>

</body>
</html>
