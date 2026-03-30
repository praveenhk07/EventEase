
<?php
session_start();
require "db_connect.php";

/* ===== ADMIN ACCESS PROTECTION ===== */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
header("Location: login.php");
exit();
}

/* ===== FETCH USERS ===== */

$result = $conn->query("SELECT id,full_name,username,email,contact,role,created_at 
FROM users 
ORDER BY created_at ASC");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Registered Users - EventEase</title>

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
FONT-SIZE: 20PX;
}

nav a:hover{
color:#3b82f6;
}

/* CONTAINER */

.container{
max-width:1600px;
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
font-size:20px;
letter-spacing:0.5px;
text-transform:uppercase;
padding:14px;
border-bottom:2px solid #3b82f6;
}

td{
padding:14px;
color:#e5e7eb;
font-size:20px;
border-bottom:1px solid #374151;
text-align:center;
}

tr:nth-child(even){
background:#1b2433;
}

tr:hover{
background:#273549;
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
<a href="event_booked.php">Booked Events</a>
<a href="participants.php">Participants</a>
<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

</header>

<div class="container">

<h2><i class="fas fa-users"></i> Registered Users</h2>

<table>

<tr>
<th>ID</th>
<th>Full Name</th>
<th>Username</th>
<th>Email</th>
<th>Contact</th>
<th>Role</th>
<th>Registered On</th>
</tr>

<?php if($result->num_rows>0): ?>

<?php while($row=$result->fetch_assoc()): ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['full_name']); ?></td>

<td><?= htmlspecialchars($row['username']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= htmlspecialchars($row['contact']); ?></td>

<td><?= htmlspecialchars($row['role']); ?></td>

<td><?= $row['created_at']; ?></td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="7" style="color:#9ca3af;">No users found</td>
</tr>

<?php endif; ?>

</table>

</div>

<footer>
© <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>

