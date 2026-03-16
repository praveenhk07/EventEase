<?php
session_start();
require "db_connect.php";

/* ===== ADMIN ACCESS PROTECTION ===== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
header("Location: login.php");
exit();
}

/* ===== APPROVE / REJECT ACTION ===== */

if (isset($_GET['action']) && isset($_GET['booking_id'])) {

$action = $_GET['action'];
$booking_id = intval($_GET['booking_id']);

if (in_array($action, ['Approved','Rejected'])) {

$stmt = $conn->prepare("UPDATE booked_events SET status=? WHERE id=?");
$stmt->bind_param("si",$action,$booking_id);
$stmt->execute();
$stmt->close();

}

header("Location: event_booked.php");
exit();

}

/* ===== FETCH EVENTS ===== */

$events = $conn->query("

SELECT b.id,b.event_type,b.event_date,b.start_time,b.end_time,
b.location,b.guests,b.budget,b.status,
u.full_name AS customer,u.email,u.contact

FROM booked_events b
JOIN users u ON b.user_id=u.id
ORDER BY b.event_date DESC

");

?>

<!DOCTYPE html>
<html>
<head>

<title>Booked Events - EventEase</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
font-family:Segoe UI;
background:#111827;
color:white;
margin:0;
}

/* HEADER */

header{
background:#0f172a;
padding:15px 60px;
display:flex;
justify-content:space-between;
align-items:center;
border-bottom:1px solid #1f2937;
}

.logo img{
height:50px;
}

nav a{
color:white;
text-decoration:none;
margin-left:25px;
}

nav a:hover{
color:#3b82f6;
}

/* CONTAINER */

.container{
max-width:1300px;
margin:50px auto;
padding:20px;
}

h2{
margin-bottom:25px;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
background:#1f2937;
border-radius:12px;
overflow:hidden;
}

th{
background:#0f172a;
color:#60a5fa;
font-size:14px;
letter-spacing:0.5px;
text-transform:uppercase;
padding:14px;
border-bottom:2px solid #3b82f6;
}

td{
padding:14px;
color:#e5e7eb;
font-size:14px;
border-bottom:1px solid #374151;
text-align:center;
}

tr:nth-child(even){
background:#1b2433;
}

tr:hover{
background:#273549;
}

/* STATUS COLORS */

.status-Pending{
color:#facc15;
font-weight:bold;
}

.status-Approved{
color:#22c55e;
font-weight:bold;
}

.status-Rejected{
color:#ef4444;
font-weight:bold;
}

/* BUTTONS */

.btn{
padding:6px 12px;
font-size:12px;
border-radius:6px;
text-decoration:none;
color:white;
margin:2px;
display:inline-block;
}

.approve{
background:#22c55e;
}

.reject{
background:#ef4444;
}

.approve:hover{
background:#16a34a;
}

.reject:hover{
background:#dc2626;
}

/* FOOTER */

footer{
background:#0f172a;
text-align:center;
padding:10px;
font-size:13px;
margin-top:50px;
border-top:1px solid #1f2937;
color:#9ca3af;
}

</style>

</head>

<body>

<header>

<div class="logo">
<a href="admin_dashboard.php">
<img src="images/logo.png">
</a>
</div>

<nav>
<a href="admin_dashboard.php">Dashboard</a>
<a href="users.php">Users</a>
<a href="participants.php">Participants</a>
<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

</header>


<div class="container">

<h2><i class="fas fa-calendar-check"></i> All Booked Events</h2>

<table>

<tr>
<th>ID</th>
<th>Customer</th>
<th>Email</th>
<th>Contact</th>
<th>Event</th>
<th>Date</th>
<th>Time</th>
<th>Location</th>
<th>Guests</th>
<th>Budget</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php if($events->num_rows>0): ?>

<?php while($row=$events->fetch_assoc()): ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['customer']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= htmlspecialchars($row['contact']); ?></td>

<td><?= htmlspecialchars($row['event_type']); ?></td>

<td><?= $row['event_date']; ?></td>

<td><?= $row['start_time']." - ".$row['end_time']; ?></td>

<td><?= htmlspecialchars($row['location']); ?></td>

<td><?= $row['guests']; ?></td>

<td>₹<?= $row['budget']; ?></td>

<td class="status-<?= $row['status']; ?>">
<?= $row['status']; ?>
</td>

<td>

<?php if($row['status']=="Pending"): ?>

<a href="?action=Approved&booking_id=<?= $row['id']; ?>" class="btn approve">Approve</a>

<a href="?action=Rejected&booking_id=<?= $row['id']; ?>" class="btn reject">Decline</a>

<?php else: ?>

—

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="12" style="color:#9ca3af;">No events booked yet</td>
</tr>

<?php endif; ?>

</table>

</div>

<footer>
© <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>
