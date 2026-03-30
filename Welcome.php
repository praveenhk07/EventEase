<?php
session_start();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EventEase - Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Poppins',sans-serif;
    background:#111827;
    color:white;
}

/* NAVBAR */
header{
    background:#0f172a;
    padding:20px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #1f2937;
}

.logo-container img{height:70px;}

nav a{
    color:#cbd5e1;
    text-decoration:none;
    margin:0 18px;
    font-size:16px;
    transition:0.3s;
}

nav a:hover{color:#3b82f6;}

.logout-btn{
    background:#ef4444;
    padding:10px 20px;
    border-radius:25px;
    font-size:14px;
}

/* DASHBOARD */
.dashboard{
    padding:100px 40px;
    text-align:center;
}

.dashboard h1{
    font-size:48px;
    margin-bottom:10px;
}

.dashboard span{color:#3b82f6;}

.dashboard p{
    color:#9ca3af;
    font-size:18px;
    margin-bottom:60px;
}

/* CARDS */
.dashboard-cards{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:45px;
}

.dash-card{
    background:linear-gradient(145deg,#1f2937,#111827);
    width:300px;
    padding:40px 25px;
    border-radius:20px;
    border:1px solid #2d3748;
    transition:0.35s ease;
    position:relative;
    overflow:hidden;
}

.dash-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:linear-gradient(120deg,transparent,rgba(59,130,246,0.15),transparent);
    opacity:0;
    transition:0.4s;
    pointer-events:none;
}

.dash-card:hover::before{opacity:1;}

.dash-card:hover{
    transform:translateY(-10px) scale(1.03);
    box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

.dash-card i{
    font-size:48px;
    color:#3b82f6;
    margin-bottom:20px;
}

.dash-card h3{
    font-size:22px;
    margin-bottom:10px;
}

.dash-card p{
    font-size:15px;
    color:#cbd5e1;
    margin-bottom:20px;
}

.dash-card a{
    text-decoration:none;
    background:linear-gradient(90deg,#3b82f6,#2563eb);
    padding:10px 22px;
    border-radius:25px;
    color:white;
    font-weight:600;
    font-size:14px;
    display:inline-block;
    transition:0.3s;
}

.dash-card a:hover{
    transform:scale(1.05);
    box-shadow:0 10px 20px rgba(59,130,246,0.4);
}

/* FOOTER */
footer{
    background:#0f172a;
    text-align:center;
    padding:18px;
    margin-top:80px;
    color:#9ca3af;
    font-size:14px;
}
</style>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="images/logo.png">
    </div>

    <nav>
       
        <a href="services.php">Events</a>
        <a href="upcoming_events.php">Live Events</a>
        <a href="contact.php">Contact</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<section class="dashboard">
    <h1>Welcome, <span><?php echo $username; ?></span> 👋</h1>
    <p>Your central hub to manage and explore events.</p>

    <div class="dashboard-cards">

        <div class="dash-card">
            <i class="fas fa-calendar-plus"></i>
            <h3>Book New Event</h3>
            <p>Create and customize your event booking.</p>
            <a href="book_event.php">Book Now</a>
        </div>

        <div class="dash-card">
            <i class="fas fa-list"></i>
            <h3>My Bookings</h3>
            <p>View your registered events.</p>
            <a href="my_bookings.php">View</a>
        </div>

        <div class="dash-card">
            <i class="fas fa-star"></i>
            <h3>Upcoming Events</h3>
            <p>Check latest and trending events.</p>
            <a href="upcoming_events.php">Explore</a>
        </div>

        <div class="dash-card">
            <i class="fas fa-map-marker-alt"></i>
            <h3>Nearby Event Halls</h3>
            <p>Find halls near your location instantly.</p>
            <a href="#" onclick="openNearbyHalls(); return false;">Find Now</a>
        </div>

    </div>

</section>

<footer>
    © <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

<script>
function openNearbyHalls(){
    navigator.geolocation.getCurrentPosition(function(position){
        let lat = position.coords.latitude;
        let lon = position.coords.longitude;
        let url = `https://www.google.com/maps/search/party+halls/@${lat},${lon},15z`;
        window.open(url, "_blank");
    }, function(){
        alert("Please allow location access");
    });
}
</script>

</body>
</html>
