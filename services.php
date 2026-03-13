<?php
// services.php

$services = [
    ["title" => "Wedding Planning","description" => "Complete wedding event planning including venue, decoration, catering, and entertainment.","icon" => "fas fa-ring"],
    ["title" => "Corporate Events","description" => "Professional management of conferences, meetings, and corporate parties.","icon" => "fas fa-building"],
    ["title" => "Birthday Parties","description" => "Fun-filled birthday party arrangements with themes, cake, and entertainment.","icon" => "fas fa-birthday-cake"],
    ["title" => "Concerts & Shows","description" => "Organizing large scale music concerts, shows, and live performances.","icon" => "fas fa-microphone"],
    ["title" => "Cultural Festivals","description" => "Managing community gatherings, cultural programs, and traditional festivals.","icon" => "fas fa-theater-masks"],
    ["title" => "Exhibitions & Trade Fairs","description" => "Arrangements for expos, trade fairs, and exhibitions with stall management.","icon" => "fas fa-store"]
];

$past_events = [
    ["name" => "Royal Wedding 2023","details" => "A grand wedding event with 500+ guests, destination decor, catering, and live music.","image" => "https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80"],
    ["name" => "Tech Conference 2024","details" => "Organized a corporate tech summit with 2000+ attendees and 50+ speakers.","image" => "https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80"],
    ["name" => "College Cultural Fest","details" => "Handled stage setup, artist management, food stalls, and security for 3-day college fest.","image" => "https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=800&q=80"],
    ["name" => "Music Concert Night","details" => "Rock concert with 10k+ crowd, stage lighting, sound systems, and VIP lounge.","image" => "https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=800&q=80"],
    ["name" => "Food & Wine Festival","details" => "A gourmet festival featuring local chefs, wine tasting, and live entertainment.","image" => "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80"],
    ["name" => "Art & Craft Expo 2023","details" => "Exhibition showcasing handmade crafts, art galleries, and workshops for attendees.","image" => "https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=800&q=80"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Our Services & Events - EventEase</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body {
    background:#111827;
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

.logo-container img {
    height:65px;   /* Logo size same as other pages */
    width:auto;
}

nav a {
    color:#cbd5e1;
    text-decoration:none;
    margin-left:25px;
    font-size:14px;
    transition:0.3s;
}

nav a:hover {
    color:#3b82f6;
}

.login-btn {
    background:#3b82f6;
    color:#fff !important;
    padding:8px 18px;
    border-radius:6px;
    font-weight:500;
}

/* ===== MAIN SECTION ===== */
.section {
    max-width:1100px;
    margin:80px auto;
    padding:0 20px;
}

.section h1 {
    text-align:center;
    font-size:32px;
    margin-bottom:50px;
    color:#3b82f6;
}

/* ===== CARDS ===== */
.container {
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:30px;
}

.card {
    flex:1 1 280px;
    background:#1f2937;
    padding:30px;
    border-radius:14px;
    border:1px solid #2d3748;
    box-shadow:0 6px 18px rgba(0,0,0,0.2);
    transition:0.3s;
    display:flex;
    flex-direction:column;
    align-items:center;
}

.card:hover {
    transform:translateY(-8px);
    border-color:#3b82f6;
}

.icon {
    font-size:40px;
    margin-bottom:15px;
    color:#3b82f6;
}

.card h3 {
    margin-bottom:12px;
    color:#fff;
    text-align:center;
}

.card p {
    font-size:14px;
    color:#cbd5e1;
    text-align:center;
}

.event-img {
    width:100%;
    height:200px;  /* Uniform height */
    object-fit:cover;
    border-radius:12px;
    margin-bottom:15px;
}

/* ===== FOOTER ===== */
footer {
    margin-top:60px;
    padding:10px 20px;
    background:#0f172a;
    border-top:1px solid #1f2937;
    text-align:center;
    font-size:12px;
    color:#9ca3af;
}

/* Responsive */
@media(max-width:768px) {
    .container {
        flex-direction:column;
        align-items:center;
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
        <a href="contact.php">Contact</a>
        <a href="services.php"><i class="fas fa-calendar-alt"></i> Events</a>
        <a href="login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
    </nav>
</header>

<!-- Services -->
<section class="section">
    <h1>Our Services</h1>
    <div class="container">
        <?php foreach ($services as $service): ?>
            <div class="card">
                <i class="<?= $service['icon']; ?> icon"></i>
                <h3><?= $service['title']; ?></h3>
                <p><?= $service['description']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Past Events -->
<section class="section">
    <h1>Our Past Events</h1>
    <div class="container">
        <?php foreach ($past_events as $event): ?>
            <div class="card">
                <img src="<?= $event['image']; ?>" class="event-img">
                <h3><?= $event['name']; ?></h3>
                <p><?= $event['details']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    &copy; <?= date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>