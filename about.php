<?php
// about.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - EventEase</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#111827; /* dark theme matching contact.php */
    color:#e5e7eb;
}

/* ===== HEADER ===== */
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 60px;
    background:#0f172a; /* dark header background */
    border-bottom:1px solid #1f2937;
}

/* Logo container */
.logo-container img{
    height:65px;     /* Increased logo size */
    width:auto;
}
/* Navigation */
nav a{
    color:#cbd5e1;
    text-decoration:none;
    margin-left:25px;
    font-size:14px;
    transition:0.3s;
}

nav a:hover{
    color:#3b82f6;
}

.login-btn{
    background:#3b82f6;
    color:#fff !important;
    padding:8px 18px;
    border-radius:6px;
    font-weight:500;
    transition:0.3s;
}

.login-btn:hover{
    background:#2563eb;
    transform:scale(1.05);
}

/* ===== SECTION ===== */
.section{
    max-width:1100px;
    margin:80px auto;
    padding:0 40px;
}

.section h2{
    font-size:32px;
    margin-bottom:25px;
    color:#3b82f6;
}

.section p{
    color:#e5e7eb;
    line-height:1.9;
    margin-bottom:20px;
}

/* ===== Mission Vision ===== */
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    margin-top:50px;
}

.card{
    background: rgba(255,255,255,0.08);
    padding:35px;
    border-radius:15px;
    backdrop-filter: blur(15px);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
    background: rgba(255,255,255,0.15);
}

.card h3{
    margin-bottom:15px;
    color:#3b82f6;
}

/* ===== Team ===== */
.team-section{
    padding:80px 40px;
    text-align:center;
}

.team-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
    margin-top:50px;
}

.team-card{
    background: rgba(255,255,255,0.08);
    padding:20px;
    border-radius:15px;
    backdrop-filter: blur(15px);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    transition:0.3s;
}

.team-card:hover{
    transform:translateY(-8px);
    background: rgba(255,255,255,0.15);
}

.team-card img{
    width:100%;
    height:240px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:15px;
}

.team-card h4{
    margin-bottom:5px;
}

.team-card span{
    color:#d1d5db;
    font-size:14px;
}

/* ===== Address Section ===== */
.address-section{
    padding:70px 40px;
    text-align:center;
}

.address-box{
    max-width:800px;
    margin:auto;
    background: rgba(255,255,255,0.08);
    padding:40px;
    border-radius:15px;
    backdrop-filter: blur(15px);
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
}

.address-box h2{
    color:#3b82f6;
    margin-bottom:20px;
    display:inline-block;
    border-bottom:2px solid #3b82f6;
    padding-bottom:6px;
}

.address-box p{
    line-height:1.9;
    color:#e5e7eb;
    margin-top:15px;
}

/* ===== Footer ===== */
footer{
    margin-top:40px;
    background:#0f172a;
    text-align:center;
    padding:15px;
    font-size:12px;
    color:#9ca3af;
}

/* Responsive */
@media(max-width:900px){
    .grid{
        grid-template-columns:1fr;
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
        <a href="about.php">About</a>
        <a href="services.php">Events</a>
        <a href="contact.php">Contact</a>
        <a href="login.php" class="login-btn">Login</a>
    </nav>
</header>

<section class="section">
    <h2>Who We Are</h2>

    <p>
        EventEase is a modern digital event management platform designed to transform 
        the way events are planned, organized, and experienced. We are a passionate 
        team of strategists, creative planners, coordinators, and technical experts 
        committed to delivering seamless and memorable event experiences.
    </p>

    <p>
        Our platform enables users to explore a wide range of events including 
        college festivals, corporate conferences, cultural celebrations, workshops, 
        and private functions. With an easy-to-use interface, secure registration 
        system, and transparent booking process, we ensure convenience at every step.
    </p>

    <p>
        At EventEase, we combine innovation with professionalism to provide 
        reliable coordination, efficient communication, and premium event execution. 
        Whether it's a small private gathering or a large-scale conference, 
        our goal is to simplify event management while maintaining excellence, 
        creativity, and trust.
    </p>

    <div class="grid">
        <div class="card">
            <h3>Our Mission</h3>
            <p>
                To simplify event management using smart digital solutions 
                while maintaining transparency and professionalism.
            </p>
        </div>

        <div class="card">
            <h3>Our Vision</h3>
            <p>
                To become a globally trusted platform delivering premium, 
                reliable, and innovative event experiences.
            </p>
        </div>
    </div>
</section>

<section class="team-section">
    <h2>Our Leadership</h2>

    <div class="team-container">
        <div class="team-card">
            <img src="https://images.unsplash.com/photo-1603415526960-f7e0328c63b1" alt="Praveen H K">
            <h4>Praveen H K</h4>
            <span>Head of Event Strategy</span>
        </div>

        <div class="team-card">
            <img src="https://images.unsplash.com/photo-1595152772835-219674b2a8a6" alt="Anish Kumar">
            <h4>Anish Kumar</h4>
            <span>Operations Director</span>
        </div>

        <div class="team-card">
            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e" alt="Arunima">
            <h4>Arunima</h4>
            <span>Technical Lead</span>
        </div>
    </div>
</section>

<section class="address-section">
    <div class="address-box">
        <h2>Our Office Address</h2>
        <p>
            Room No 119, First Floor <br>
            EventEase Corporate Hub <br>
            UVCE Boys Hostel <br>
            Near Central College Metro Station <br>
            Bengaluru, Karnataka – 560001 <br>
            India
        </p>
    </div>
</section>

<footer>
    © <?= date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>