<?php
// book_event.php
session_start();
require "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $eventType = $_POST['event_type'];
    $eventDate = $_POST['event_date'];
    $startTime = $_POST['start_time'];
    $endTime = $_POST['end_time'];
    $location = $_POST['location'];
    $guests = $_POST['guests'];
    $budget = $_POST['budget'];
    $requirements = $_POST['requirements'];
    $catering = $_POST['catering'];
    $decoration = $_POST['decoration'];
    $message = $_POST['message'];

    $userEmail = $_SESSION['username'];

    $stmt = $conn->prepare("INSERT INTO booked_events 
        (user_id, event_type, event_date, start_time, end_time, location, guests, budget, requirements, catering, decoration, message)
        VALUES ((SELECT id FROM users WHERE username = ?), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssiddsss", 
        $userEmail, $eventType, $eventDate, $startTime, $endTime, 
        $location, $guests, $budget, $requirements, 
        $catering, $decoration, $message
    );

    if ($stmt->execute()) {
        $success = "Your event request has been submitted successfully!";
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI',sans-serif;
    background:#111827;
    color:white;
}

/* ===== NAVBAR (Same as Index) ===== */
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

/* ===== HERO ===== */
.hero{
    padding:70px 20px;
    text-align:center;
}

.hero h1{
    font-size:40px;
    margin-bottom:10px;
}

.hero p{
    color:#cbd5e1;
}

/* ===== FORM SECTION ===== */
.form-section{
    max-width:800px;
    margin:40px auto;
    background:#1f2937;
    padding:40px;
    border-radius:20px;
    border:1px solid #2d3748;
}

.booking-form{
    display:grid;
    gap:20px;
}

.booking-form label{
    font-weight:600;
    color:#e5e7eb;
}

.booking-form input,
.booking-form select,
.booking-form textarea{
    padding:12px;
    border-radius:10px;
    border:1px solid #374151;
    background:#111827;
    color:white;
}

.booking-form input:focus,
.booking-form select:focus,
.booking-form textarea:focus{
    outline:none;
    border-color:#3b82f6;
}

.time-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

/* Submit Button */
.btn-submit{
    background:#3b82f6;
    color:white;
    padding:14px;
    border:none;
    border-radius:30px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.btn-submit:hover{
    background:#2563eb;
    transform:translateY(-2px);
}

/* Success Message */
.success-message{
    background:#065f46;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
}

.error-message{
    background:#7f1d1d;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
}

/* ===== FOOTER ===== */
footer{
    background:#0f172a;
    text-align:center;
    padding:18px;
    font-size:14px;
    margin-top:50px;
    border-top:1px solid #1f2937;
    color:#9ca3af;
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
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<section class="hero">
    <h1>Book Your Event 🎉</h1>
    <p>Provide complete details to help us organize your event perfectly.</p>
</section>

<section class="form-section">

<?php if (!empty($success)): ?>
    <div class="success-message"><?php echo $success; ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="error-message"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" class="booking-form">

<label>Event Type</label>
<select name="event_type" required>
    <option value="">-- Select Event --</option>
    <option value="College Event">College Event</option>
    <option value="Family Event">Family Event</option>
    <option value="Birthday Party">Birthday Party</option>
    <option value="Wedding">Wedding</option>
    <option value="Seminar/Conference">Seminar / Conference</option>
</select>

<label>Event Date</label>
<input type="date" name="event_date" required>

<div class="time-grid">
<div>
<label>Start Time</label>
<input type="time" name="start_time" required>
</div>
<div>
<label>End Time</label>
<input type="time" name="end_time" required>
</div>
</div>

<label>Event Location</label>
<input type="text" name="location" required>

<label>Number of Attendees</label>
<input type="number" name="guests" required>

<label>Estimated Budget (₹)</label>
<input type="number" name="budget" required>

<label>Special Requirements</label>
<textarea name="requirements"></textarea>

<label>Catering Required?</label>
<select name="catering">
    <option value="Yes">Yes</option>
    <option value="No">No</option>
</select>

<label>Decoration Theme</label>
<select name="decoration">
    <option value="Classic">Classic</option>
    <option value="Modern">Modern</option>
    <option value="Traditional">Traditional</option>
    <option value="Custom">Custom</option>
</select>

<label>Additional Notes</label>
<textarea name="message"></textarea>

<button type="submit" class="btn-submit">Submit Booking</button>

</form>
</section>

<footer>
    © <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>