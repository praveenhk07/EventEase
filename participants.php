<?php
session_start();
require "db_connect.php";

/* ===== ADMIN PROTECTION ===== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* ===== EVENT FILTER ===== */
$eventFilter = isset($_GET['event']) ? $_GET['event'] : "";

/* ===== GET EVENTS ===== */
$events = $conn->query("SELECT DISTINCT event_title FROM event_registration");

/* ===== PARTICIPANTS QUERY (Using Prepared Statements for Security) ===== */
if($eventFilter != ""){
    $stmt = $conn->prepare("SELECT * FROM event_registration WHERE event_title=? ORDER BY id DESC");
    $stmt->bind_param("s", $eventFilter);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM event_registration ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Participants - EventEase</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{ font-family:Segoe UI; background:#111827; color:white; margin:0; }
header{ background:#0f172a; padding:18px 60px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #1f2937; }
.logo img{ height:55px; }
nav a{ color:#e5e7eb; text-decoration:none; margin-left:30px; font-size:16px; font-weight:500; }
nav a:hover{ color:#3b82f6; }
.container{ max-width:1600px; margin:40px auto; padding:30px; background:#0f172a; border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,0.4); }
h2{ margin-bottom:30px; font-size:26px; color:#60a5fa; }
.filter-box{ margin-bottom:30px; display:flex; gap:15px; align-items:center; }
select{ padding:12px 15px; border-radius:10px; border:none; background:#1f2937; color:white; font-size:15px; }
button, .btn-print{ padding:12px 22px; background:#3b82f6; border:none; border-radius:10px; color:white; font-size:15px; cursor:pointer; transition:0.3s; text-decoration:none; display:inline-block; }
button:hover, .btn-print:hover{ background:#2563eb; }
.btn-print{ background:#10b981; margin-left:10px; }
table{ width:100%; border-collapse:collapse; background:#1f2937; border-radius:14px; overflow:hidden; }
th{ background:#020617; color:#60a5fa; font-size:20px; padding:16px; border-bottom:2px solid #3b82f6; }
td{ padding:16px; font-size:20px; color:#e5e7eb; border-bottom:1px solid #374151; text-align:center; }
tr:nth-child(even){ background:#19212e; }

/* SIGNATURE BOX (Hidden on Screen) */
.print-footer { display: none; }
.print-header { display: none; }

/* ===== PRINT STYLES ===== */
@media print {
    @page { margin: 1cm; }
    body { background: white !important; color: black !important; }
    header, .filter-box, .btn-print, nav { display: none !important; }
    .container { box-shadow: none !important; margin: 0 !important; width: 100% !important; background: white !important; }
    h2 { color: black !important; text-align: center; }

    /* Show Print Header/Logo in COLOR */
    .print-header { display: block !important; text-align: center; margin-bottom: 20px; }
    .print-header img { height: 80px; /* colored logo */ }

    /* Table adjustments - keep color styling */
    table { background: #f9fafb !important; color: black !important; border: 1px solid #ddd !important; }
    th { background: #3b82f6 !important; color: white !important; border: 1px solid #ddd !important; font-size: 12px; }
    td { color: black !important; border: 1px solid #ddd !important; font-size: 11px; padding: 8px; }
    tr:nth-child(even) { background: #e5e7eb !important; }

    /* Manager signature */
    .print-footer { 
        display: flex !important; 
        justify-content: flex-end; 
        margin-top: 50px; 
    }
    .sig-box { 
        text-align: center; 
        width: 200px; 
        border-top: 1px solid black; 
        padding-top: 10px; 
        color: black;
    }
}
</style>
</head>
<body>

<header>
    <div class="logo">
        <a href="admin_dashboard.php"><img src="images/logo.png"></a>
    </div>
    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="event_booked.php">Booked Events</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <div class="print-header">
        <img src="images/logo.png" alt="Logo">
        <h1>Event Participant Report</h1>
        <p>Generated on: <?php echo date("F j, Y, g:i a"); ?></p>
    </div>

    <h2><i class="fas fa-user-check"></i> Event Participants</h2>

    <div class="filter-box">
        <form method="GET" style="display:flex; gap:10px; align-items:center;">
            <label>Filter by Event:</label>
            <select name="event">
                <option value="">All Events</option>
                <?php 
                $events->data_seek(0); 
                while($e=$events->fetch_assoc()){ ?>
                    <option value="<?php echo $e['event_title']; ?>" <?php if($eventFilter==$e['event_title']) echo "selected"; ?>>
                        <?php echo $e['event_title']; ?>
                    </option>
                <?php } ?>
            </select>
            <button type="submit">Filter</button>
        </form>
        
        <button onclick="window.print()" class="btn-print">
            <i class="fas fa-print"></i> Print Report
        </button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Event</th>
                <th>T-Shirt</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row=$result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td><?php echo $row['event_title']; ?></td>
                <td><?php echo $row['tshirt_size']; ?></td>
                <td>₹ <?php echo $row['amount']; ?></td>
                <td><?php echo $row['registration_date']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="print-footer">
        <div class="sig-box">
            <p><strong>Manager Signature</strong></p>
            <p>(Authorized Signatory)</p>
        </div>
    </div>

</div>

</body>
</html>