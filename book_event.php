<?php
session_start();
require "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $eventType = $_POST['event_type'];
    $eventDate = $_POST['event_date'];

    // Time values
    $startHour = $_POST['start_hour'];
    $startMin = $_POST['start_min'];
    $startAmpm = $_POST['start_ampm'];

    $endHour = $_POST['end_hour'];
    $endMin = $_POST['end_min'];
    $endAmpm = $_POST['end_ampm'];

    $location = $_POST['location'];
    $hallName = $_POST['hall_name'];
    $guests = $_POST['guests'];
    $budget = $_POST['budget'];
    $requirements = $_POST['requirements'];
    $catering = $_POST['catering'];
    $decoration = $_POST['decoration'];
    $message = $_POST['message'];

    $userEmail = $_SESSION['username'];

    $stmt = $conn->prepare("INSERT INTO booked_events 
        (user_id, event_type, event_date, 
        start_hour, start_min, start_ampm, 
        end_hour, end_min, end_ampm, 
        location, hall_name, guests, budget, requirements, catering, decoration, message)
        
        VALUES (
        (SELECT id FROM users WHERE username = ?), 
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("ssiiiiisssiidssss", 
        $userEmail, 
        $eventType, 
        $eventDate, 
        
        $startHour,
        $startMin,
        $startAmpm,
        
        $endHour,
        $endMin,
        $endAmpm,
        
        $location, 
        $hallName, 
        $guests, 
        $budget, 
        $requirements, 
        $catering, 
        $decoration, 
        $message
    );

    if ($stmt->execute()) {
        $success = "🎉 Your event request has been submitted successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Event - EventEase</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#0f172a,#020617);
    color:white;
    font-size:20px;
}

/* HEADER */
header{
    background:#0f172a;
    padding:20px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo-container img{ height:70px; }

nav a{
    color:white;
    text-decoration:none;
    margin:0 20px;
    font-size:20px;
}
.logout-btn{
    background:#ef4444;
    padding:12px 24px;
    border-radius:30px;
}

/* MAIN */
.container{
    max-width:1300px;
    margin:60px auto;
    padding:40px;
}
.card{
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(18px);
    border-radius:30px;
    padding:60px;
}
.card h2{
    font-size:42px;
    margin-bottom:40px;
    text-align:center;
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
}
.full{ grid-column:1/3; }

label{
    font-size:22px;
    margin-bottom:10px;
    display:block;
}

input, select, textarea{
    width:100%;
    padding:18px;
    border-radius:14px;
    border:1px solid #334155;
    background:#020617;
    color:white;
    font-size:20px;
}

/* TIME GRID FIX */
.time-select{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:10px;
}

textarea{ min-height:150px; }

.btn{
    margin-top:40px;
    width:100%;
    padding:20px;
    border:none;
    border-radius:50px;
    background:linear-gradient(90deg,#3b82f6,#8b5cf6);
    color:white;
    font-size:24px;
    font-weight:700;
    cursor:pointer;
}

.success{
    background:#065f46;
    padding:18px;
    margin-bottom:25px;
    border-radius:12px;
    text-align:center;
}
.error{
    background:#7f1d1d;
    padding:18px;
    margin-bottom:25px;
    border-radius:12px;
    text-align:center;
}

/* FOOTER */
footer{
    text-align:center;
    padding:25px;
    font-size:18px;
    color:#9ca3af;
}
</style>
</head>

<body>

<!-- HEADER -->
<header>
    <div class="logo-container">
        <img src="images/logo.png">
    </div>
    <nav>
        <a href="welcome.php">Dashboard</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<div class="container">
<div class="card">
<h2>🎉 Book Your Event</h2>

<?php if (!empty($success)): ?>
<div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
<div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST">

<div class="grid">

<div>
<label>Event Type</label>
<select name="event_type" required>
<option>Wedding</option>
<option>Birthday</option>
<option>College Event</option>
<option>Conference</option>
</select>
</div>

<div>
<label>Event Date</label>
<input type="date" name="event_date" required>
</div>

<div>
<label>Start Time</label>
<div class="time-select">
<select name="start_hour"><?php for($i=1;$i<=12;$i++) echo "<option>$i</option>"; ?></select>
<select name="start_min">
<option>00</option><option>15</option><option>30</option><option>45</option>
</select>
<select name="start_ampm">
<option>AM</option><option>PM</option>
</select>
</div>
</div>

<div>
<label>End Time</label>
<div class="time-select">
<select name="end_hour"><?php for($i=1;$i<=12;$i++) echo "<option>$i</option>"; ?></select>
<select name="end_min">
<option>00</option><option>15</option><option>30</option><option>45</option>
</select>
<select name="end_ampm">
<option>AM</option><option>PM</option>
</select>
</div>
</div>

<div class="full">
<label>Event Location</label>
<input type="text" name="location" required>
</div>

<div class="full">
<label>Party Hall Name / Link</label>
<input type="text" name="hall_name">
</div>

<div>
<label>Guests</label>
<input type="number" name="guests">
</div>

<div>
<label>Budget (₹)</label>
<input type="number" name="budget">
</div>

<div>
<label>Catering</label>
<select name="catering">
<option>Yes</option>
<option>No</option>
</select>
</div>

<div>
<label>Decoration</label>
<select name="decoration">
<option>Classic</option>
<option>Modern</option>
<option>Traditional</option>
<option>Custom</option>
</select>
</div>

<div class="full">
<label>Special Requirements</label>
<textarea name="requirements"></textarea>
</div>

<div class="full">
<label>Additional Notes</label>
<textarea name="message"></textarea>
</div>

</div>

<button class="btn">🚀 Submit Booking</button>

</form>
</div>
</div>

<!-- FOOTER -->
<footer>
© <?php echo date("Y"); ?> EventEase | All Rights Reserved
</footer>

</body>
</html>