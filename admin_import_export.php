<?php
session_start();
include 'db.php'; // make sure this file is in the same folder

if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') {
    header("Location: login.php");
    exit;
}

$msg = '';
$backupFolder = __DIR__ . '/sql_backups';

// Create backup folder if not exists
if (!is_dir($backupFolder)) mkdir($backupFolder, 0777, true);

// --- EXPORT ---
if (isset($_GET['export']) && $_GET['export'] === '1') {
    $tables = ['users','events','bookings','system_logs'];
    $sqlDump = "-- SQL Export\n-- Generated: ".date('Y-m-d H:i:s')."\n\n";
    foreach ($tables as $t) {
        $res = mysqli_query($conn, "SHOW CREATE TABLE `$t`");
        $row = mysqli_fetch_assoc($res);
        $sqlDump .= $row['Create Table'].";\n\n";

        $data = mysqli_query($conn, "SELECT * FROM `$t`");
        while ($r = mysqli_fetch_assoc($data)) {
            $cols = array_map(fn($c)=>"`$c`", array_keys($r));
            $vals = array_map(fn($v)=>"'".addslashes($v)."'", array_values($r));
            $sqlDump .= "INSERT INTO `$t` (".implode(',', $cols).") VALUES (".implode(',', $vals).");\n";
        }
        $sqlDump .= "\n\n";
    }
    $filename = $backupFolder.'/backup_'.date('Ymd_His').'.sql';
    file_put_contents($filename, $sqlDump);
    mysqli_query($conn, "INSERT INTO system_logs (user,action) VALUES ('{$_SESSION['user']['name']}','Exported database: ".basename($filename)."')");
    $msg = "Database exported: ".basename($filename);
}

// --- IMPORT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['sqlfile'])) {
    $f = $_FILES['sqlfile'];
    if ($f['error'] === 0) {
        $content = file_get_contents($f['tmp_name']);
        if ($content) {
            // Remove CREATE DATABASE / USE statements
            $content = preg_replace('/CREATE DATABASE.*?;/i', '', $content);
            $content = preg_replace('/USE.*?;/i', '', $content);

            if (mysqli_multi_query($conn, $content)) {
                do {} while (mysqli_more_results($conn) && mysqli_next_result($conn));
                mysqli_query($conn, "INSERT INTO system_logs (user,action) VALUES ('{$_SESSION['user']['name']}','Imported SQL file: {$f['name']}')");
                $msg = "Import completed successfully.";
            } else {
                $msg = "Import failed: ".mysqli_error($conn);
            }
        } else {
            $msg = "Uploaded file is empty.";
        }
    } else {
        $msg = "File upload error.";
    }
}

// --- DELETE backup ---
if (isset($_GET['delete'])) {
    $file = basename($_GET['delete']);
    $path = $backupFolder.'/'.$file;
    if (file_exists($path)) {
        unlink($path);
        mysqli_query($conn, "INSERT INTO system_logs (user,action) VALUES ('{$_SESSION['user']['name']}','Deleted backup file: $file')");
        $msg = "Deleted backup: $file";
    }
}

// List all backups
$backups = array_diff(scandir($backupFolder), ['.','..']);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Import / Export SQL</title>
<style>
body{margin:0;font-family:Arial;background:linear-gradient(to right,#0A4D68,#088395);color:white}
.topbar{background:orange;padding:15px 20px;text-align:center;font-size:24px;font-weight:bold}
.wrap{display:flex}
.sidebar{width:220px;background:#808588;padding:20px;min-height:100vh}
.sidebar a{display:block;color:white;text-decoration:none;padding:12px 20px;margin-bottom:5px;border-radius:6px}
.sidebar a:hover{background:linear-gradient(to right,#0A4D68,#088395)}
.main{flex:1;padding:20px}
.card{background:rgba(255,255,255,0.1);padding:20px;border-radius:10px}
.btn{padding:6px 10px;border-radius:6px;text-decoration:none;background:orange;color:white;margin-right:5px}
.btn:hover{background:#ff6b6b}
input[type=file]{padding:8px;margin-right:5px;border-radius:6px;border:none;background:rgba(255,255,255,0.1);color:white}
.msg{padding:10px;background:rgba(0,0,0,0.2);margin-bottom:15px;border-radius:6px}
table{width:100%;border-collapse:collapse;margin-top:15px;color:white}
th,td{padding:10px;border-bottom:1px solid rgba(255,255,255,0.3)}
th{background: rgba(255,165,0,0.3)}
</style>
</head>
<body>

<div class="topbar">Admin Dashboard - Import / Export SQL</div>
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
            <h2>Import SQL File</h2>
            <?php if($msg) echo "<div class='msg'>".htmlspecialchars($msg)."</div>"; ?>
            <form method="post" enctype="multipart/form-data">
                <input type="file" name="sqlfile" accept=".sql" required>
                <button type="submit" class="btn">Import</button>
            </form>

            <hr style="border:1px solid rgba(255,255,255,0.3); margin:15px 0;">

            <h2>Export Database</h2>
            <a class="btn" href="admin_import_export.php?export=1">Export Now</a>

            <hr style="border:1px solid rgba(255,255,255,0.3); margin:15px 0;">

            <h2>Backup Files</h2>
            <table>
                <tr><th>File Name</th><th>Actions</th></tr>
                <?php foreach($backups as $b): ?>
                    <tr>
                        <td><?=htmlspecialchars($b)?></td>
                        <td>
                            <a class="btn" href="sql_backups/<?=urlencode($b)?>" download>Download</a>
                            <a class="btn" href="?delete=<?=urlencode($b)?>" onclick="return confirm('Delete this backup?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

        </div>
    </div>
</div>
</body>
</html>
