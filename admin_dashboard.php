
<?php
session_start();
require "db_connect.php";

/* ===== ADMIN ACCESS PROTECTION ===== */

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* ===== COUNTS ===== */

$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

$totalEvents = $conn->query("SELECT COUNT(*) as count FROM booked_events")->fetch_assoc()['count'];

$pendingEvents = $conn->query("SELECT COUNT(*) as count FROM booked_events WHERE status='Pending'")->fetch_assoc()['count'];

$totalParticipants = $conn->query("SELECT COUNT(*) as count FROM event_registration")->fetch_assoc()['count'];


/* ===== ADD EVENT ===== */

$msg="";

if(isset($_POST['add_event'])){

$title=$_POST['title'];
$description=$_POST['description'];
$event_date=$_POST['event_date'];
$event_time=$_POST['event_time'];
$venue=$_POST['venue'];
$price=$_POST['price'];

$sql="INSERT INTO upcoming_events (title,description,event_date,event_time,venue,price)
VALUES ('$title','$description','$event_date','$event_time','$venue','$price')";

if($conn->query($sql)===TRUE){
$msg="Event Added Successfully!";
}else{
$msg="Error adding event";
}

}


/* ===== DELETE EVENT ===== */

if(isset($_GET['delete_event'])){

$id=$_GET['delete_event'];

$conn->query("DELETE FROM upcoming_events WHERE id=$id");

header("Location: admin_dashboard.php");
exit();

}


/* ===== FETCH UPCOMING EVENTS ===== */

$events = $conn->query("SELECT * FROM upcoming_events ORDER BY event_date ASC");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Admin Dashboard - EventEase</title>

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
height:55px;
}

nav a{
color:white;
text-decoration:none;
margin-left:25px;
font-weight:500;
font-size: 20PX;
transition:0.3s;
}

nav a:hover{
color:#3b82f6;
}

/* CONTAINER */

.container{
max-width:1600px;
margin:60px auto;
padding:20px;
}

/* DASHBOARD CARDS */

.cards{
display:flex;
gap:30px;
flex-wrap:wrap;
}

.card{
flex:1;
min-width:260px;
background:#1f2937;
padding:35px 30px;
border-radius:20px;
border:1px solid #2d3748;
text-align:center;
transition:0.3s;
}

.card:hover{
transform:translateY(-6px);
background:#273549;
}

.card i{
font-size:40px;
color:#3b82f6;
margin-bottom:15px;
}

.card h2{
margin:10px 0;
font-size:32px;
}

.card p{
color:#9ca3af;
margin-bottom:15px;
}

.card-btn{
display:inline-block;
margin-top:10px;
padding:6px 14px;
font-size:18px;
background:#3b82f6;
color:white;
text-decoration:none;
border-radius:20px;
transition:0.3s;
}

.card-btn:hover{
background:#2563eb;
transform:scale(1.05);
}


/* EVENT FORM */

.event-form{
margin-top:60px;
background:#1f2937;
padding:40px;
border-radius:20px;
border:1px solid #2d3748;
}

.event-form h2{
margin-bottom:25px;
font-size:26px;
}

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.form-grid-full{
grid-column:1/3;
}

.event-form input,
.event-form textarea{
width:100%;
padding:14px;
border-radius:10px;
border:1px solid #374151;
background:#111827;
color:white;
font-size:18px;
}

.event-form textarea{
height:120px;
resize:none;
}

.event-form input:focus,
.event-form textarea:focus{
border-color:#3b82f6;
outline:none;
}

.event-form button{
margin-top:25px;
padding:14px 25px;
border:none;
border-radius:10px;
background:#3b82f6;
color:white;
font-size:16px;
font-weight:600;
cursor:pointer;
}

.event-form button:hover{
background:#2563eb;
}

.success{
background:#065f46;
padding:10px;
border-radius:8px;
margin-bottom:15px;
color:#6ee7b7;
}


/* EVENTS TABLE */

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
padding:12px;
text-align:center;
font-size: 20PX;
border-bottom:1px solid #374151;
}

th{
background:#111827;
}

.delete-btn{
background:#ef4444;
padding:6px 14px;
border-radius:6px;
color:white;
text-decoration:none;
}

.delete-btn:hover{
background:#dc2626;
}


/* FOOTER */

footer{
margin-top:40px;
background:#0f172a;
text-align:center;
padding:10px;
font-size:12px;
color:#9ca3af;
}

 .large-text {
    font-size: 24px;
    font-weight: bold;
    color: #333; /* optional color */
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
<a href="event_booked.php">Booked Events</a>
<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

</header>


<div class="container">


<div class="cards">

<div class="card">
<i class="fas fa-users"></i>
<h2><?php echo $totalUsers; ?></h2>
<p class="large-text">Total Users</p>
<a href="users.php" class="card-btn">View User Information</a>
</div>

<div class="card">
<i class="fas fa-calendar-check"></i>
<h2><?php echo $totalEvents; ?></h2>
<p class="large-text">Total Events Booked</p>
<a href="event_booked.php" class="card-btn">View Booked Events</a>
</div>

<div class="card">
<i class="fas fa-user-check"></i>
<h2><?php echo $totalParticipants; ?></h2>
<p class="large-text">Total Participants</p>
<a href="participants.php" class="card-btn">View Participants</a>
</div>

<div class="card">
<i class="fas fa-hourglass-half"></i>
<h2><?php echo $pendingEvents; ?></h2>
<p class="large-text">Pending Event Requests</p>
</div>

</div>


<div class="event-form">

<h2><i class="fas fa-calendar-plus"></i> Add Upcoming Event</h2>

<?php if($msg!=""){ ?>
<div class="success"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST">

<div class="form-grid">

<input type="text" name="title" placeholder="Event Title" required>

<input type="text" name="venue" placeholder="Event Venue" required>

<input type="date" name="event_date" required>

<input type="time" name="event_time" required>

<input type="number" name="price" placeholder="Registration Fee (₹)" required>

<textarea name="description" placeholder="Event Description" class="form-grid-full" required></textarea>

</div>

<button type="submit" name="add_event">
<i class="fas fa-plus-circle"></i> Add Event
</button>

</form>

</div>


<div class="event-form">

<h2><i class="fas fa-calendar"></i> Manage Upcoming Events</h2>

<table>

<tr>
<th>Title</th>
<th>Date</th>
<th>Time</th>
<th>Venue</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php while($row=$events->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['event_time']; ?></td>
<td><?php echo $row['venue']; ?></td>
<td>₹<?php echo $row['price']; ?></td>

<td>
<a class="delete-btn"
href="admin_dashboard.php?delete_event=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this event?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>


<footer>

© <?php echo date("Y"); ?> EventEase. All Rights Reserved.

</footer>


</body>
</html>
