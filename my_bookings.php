<?php
session_start();
require "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT event_type, event_date, start_time, end_time, location, guests, budget, status 
                        FROM booked_events 
                        WHERE user_id = ?
                        ORDER BY event_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings - EventEase</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:#111827;
    color:white;
}

/* ===== NAVBAR ===== */
header{
    background:#0f172a;
    padding:18px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #1f2937;
}

.logo-container img{
    height:65px;
}

nav a{
    color:white;
    text-decoration:none;
    margin:0 15px;
    font-weight:500;
    transition:0.3s;
}

nav a:hover{
    color:#3b82f6;
}

.logout-btn{
    background:#ef4444;
    padding:8px 18px;
    border-radius:25px;
    color:white !important;
    font-weight:600;
}

/* ===== CONTAINER ===== */
.container{
    max-width:1100px;
    margin:60px auto;
    padding:40px;
}

.container h2{
    margin-bottom:30px;
    font-size:32px;
    text-align:center;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    background:#1f2937;
    border-radius:15px;
    overflow:hidden;
    border:1px solid #2d3748;
}

th{
    background:#3b82f6;
    padding:15px;
    text-align:left;
    font-weight:600;
}

td{
    padding:15px;
    border-top:1px solid #2d3748;
    color:#e5e7eb;
}

tr:hover{
    background:#273549;
}

/* Status Colors */
.status-confirmed{
    color:#22c55e;
    font-weight:bold;
}

.status-pending{
    color:#facc15;
    font-weight:bold;
}

.status-rejected{
    color:#ef4444;
    font-weight:bold;
}

/* No Bookings */
.no-booking{
    text-align:center;
    padding:20px;
    color:#9ca3af;
}

/* ===== FOOTER ===== */
/* ===== PROFESSIONAL FOOTER ===== */
footer{
    background:#0f172a;
    color:#9ca3af;
    text-align:center;
    padding:15px 10px;
    font-size:14px;
    border-top:1px solid #1f2937;
    width:100%;
}

/* Make page full height so footer stays at bottom */
html, body{
    height:100%;
}

body{
    display:flex;
    flex-direction:column;
}

.container, .form-section{
    flex:1;
}
</style>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="images/logo.png" alt="EventEase Logo">
    </div>

    <nav>
        <a href="welcome.php">Dashboard</a>
        <a href="book_event.php">Book Event</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>My Bookings</h2>

    <table>
        <tr>
            <th>Event</th>
            <th>Date</th>
            <th>Time</th>
            <th>Location</th>
            <th>Guests</th>
            <th>Budget</th>
            <th>Status</th>
        </tr>

        <?php if (!empty($bookings)): ?>
            <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?php echo htmlspecialchars($booking['event_type']); ?></td>
                <td><?php echo htmlspecialchars($booking['event_date']); ?></td>
                <td><?php echo htmlspecialchars($booking['start_time'] . " - " . $booking['end_time']); ?></td>
                <td><?php echo htmlspecialchars($booking['location']); ?></td>
                <td><?php echo htmlspecialchars($booking['guests']); ?></td>
                <td>₹<?php echo htmlspecialchars($booking['budget']); ?></td>
                <td class="status-<?php echo strtolower($booking['status']); ?>">
                    <?php echo htmlspecialchars($booking['status']); ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="no-booking">No bookings found</td>
            </tr>
        <?php endif; ?>
    </table>

</div>

<footer>
    © <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>