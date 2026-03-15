<?php
session_start();

/* Example dynamic name (if stored in session) */
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EventEase - Dashboard</title>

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
    width:auto;
}

nav a{
    color:white;
    text-decoration:none;
    margin:0 15px;
    font-weight:500;
    transition:0.3s ease;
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

.logout-btn:hover{
    background:#dc2626;
    transform:scale(1.05);
}

/* ===== DASHBOARD ===== */
.dashboard{
    padding:80px 40px;
    text-align:center;
}

.dashboard h1{
    font-size:42px;
    margin-bottom:10px;
}

.dashboard span{
    color:#3b82f6;
}

.dashboard p{
    color:#cbd5e1;
    margin-bottom:50px;
}

/* ===== STATS ===== */
.stats{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    margin-bottom:70px;
}

.stat-box{
    background:#1f2937;
    padding:30px 40px;
    border-radius:18px;
    width:220px;
    border:1px solid #2d3748;
}

.stat-box h2{
    font-size:28px;
    color:#3b82f6;
}

.stat-box p{
    font-size:14px;
    color:#cbd5e1;
    margin-top:8px;
}

/* ===== CARDS ===== */
.dashboard-cards{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:40px;
}

.dash-card{
    background:#1f2937;
    width:300px;
    padding:40px 30px;
    border-radius:20px;
    border:1px solid #2d3748;
    transition:0.4s ease;
}

.dash-card i{
    font-size:45px;
    color:#3b82f6;
    margin-bottom:20px;
}

.dash-card h3{
    margin-bottom:10px;
}

.dash-card p{
    font-size:14px;
    color:#cbd5e1;
    margin-bottom:20px;
}

.dash-card a{
    text-decoration:none;
    background:#3b82f6;
    padding:10px 20px;
    border-radius:25px;
    color:white;
    font-weight:600;
    display:inline-block;
}

.dash-card a:hover{
    background:#2563eb;
}

.dash-card:hover{
    transform:translateY(-10px);
    background:#273549;
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

/* ===== INFO SECTION ===== */
.info-section{
    margin-top:80px;
    max-width:800px;
    margin-left:auto;
    margin-right:auto;
    color:#cbd5e1;
    line-height:1.7;
}

/* ===== FOOTER ===== */
footer{
    background:#0f172a;
    text-align:center;
    padding:18px;
    font-size:14px;
    margin-top:80px;
    border-top:1px solid #1f2937;
    color:#9ca3af;
}

@media(max-width:768px){
    header{
        flex-direction:column;
    }
    nav{
        margin-top:10px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="images/logo.png" alt="EventEase Logo">
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="services.php">Events</a>
        <a href="upcoming_events.php">Live Events</a>
        <a href="contact.php">Contact</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<section class="dashboard">
    <h1>Welcome, <span><?php echo $username; ?></span> 👋</h1>
    <p>Your central hub to manage and explore events with EventEase.</p>

    <!-- Stats Section -->
    <
    <!-- Dashboard Cards -->
    <div class="dashboard-cards">

        <div class="dash-card">
            <i class="fas fa-calendar-plus"></i>
            <h3>Book New Event</h3>
            <p>Create and customize your new event booking easily.</p>
            <a href="book_event.php">Book Now</a>
        </div>

        <div class="dash-card">
            <i class="fas fa-list"></i>
            <h3>My Bookings</h3>
            <p>View and manage your registered events.</p>
            <a href="my_bookings.php">View</a>
        </div>

        <div class="dash-card">
            <i class="fas fa-star"></i>
            <h3>Upcoming Events</h3>
            <p>Check out the latest live and trending events.</p>
            <a href="upcoming_events.php">Explore</a>
        </div>

    </div>

    <!-- Professional Info -->
    <div class="info-section">
        <h2 style="margin-bottom:15px;">Why Use EventEase Dashboard?</h2>
        <p>
            The EventEase dashboard provides a seamless experience for managing all your event activities.
            From booking new events to tracking your previous celebrations, everything is organized in one place.
            Our platform ensures transparency, ease of access, and professional event coordination.
        </p>
    </div>

</section>

<footer>
    © <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>