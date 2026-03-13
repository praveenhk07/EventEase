<?php // index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EventEase</title>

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

.login-btn{
    background:#3b82f6;
    padding:8px 18px;
    border-radius:25px;
    color:white !important;
    font-weight:600;
}

.login-btn:hover{
    background:#2563eb;
    transform:scale(1.05);
}

/* ===== HERO ===== */
.hero{
    background:linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)),
    url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30');
    background-size:cover;
    background-position:center;
    height:90vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:20px;
}

.hero-content h1{
    font-size:55px;
    margin-bottom:15px;
}

.hero-content p{
    font-size:20px;
    margin-bottom:30px;
    color:#d1d5db;
}

.btn{
    background:#3b82f6;
    color:white;
    padding:12px 28px;
    margin:10px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s ease;
}

.btn:hover{
    background:#2563eb;
    transform:translateY(-3px);
}

/* ===== CATEGORIES ===== */
.categories{
    padding:100px 40px;
    text-align:center;
}

.categories h2{
    font-size:36px;
    margin-bottom:70px;
    position:relative;
}

.categories h2::after{
    content:'';
    width:80px;
    height:4px;
    background:#3b82f6;
    display:block;
    margin:15px auto 0;
    border-radius:2px;
}

.card-container{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:40px;
}

.category-card{
    background:#1f2937;
    width:280px;
    padding:40px 25px;
    border-radius:20px;
    transition:0.4s ease;
    border:1px solid #2d3748;
}

.category-card i{
    font-size:45px;
    color:#3b82f6;
    margin-bottom:20px;
}

.category-card h3{
    margin-bottom:15px;
    font-size:20px;
}

.category-card p{
    font-size:14px;
    color:#cbd5e1;
    line-height:1.6;
}

.category-card:hover{
    transform:translateY(-12px);
    background:#273549;
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

/* ===== FEATURES ===== */
.features{
    padding:100px 40px;
    text-align:center;
}

.features h2{
    font-size:32px;
    margin-bottom:60px;
}

.feature-grid{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:30px;
}

.feature-card{
    background:#1f2937;
    width:260px;
    padding:30px;
    border-radius:18px;
    transition:0.4s ease;
    border:1px solid #2d3748;
}

.feature-card i{
    font-size:36px;
    margin-bottom:15px;
    color:#3b82f6;
}

.feature-card h4{
    margin-bottom:10px;
}

.feature-card p{
    font-size:14px;
    color:#cbd5e1;
}

.feature-card:hover{
    transform:translateY(-10px);
    background:#273549;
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

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    .hero-content h1{
        font-size:38px;
    }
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
        <a href="about.php">About</a>
        <a href="services.php">Events</a>
        <a href="contact.php">Contact</a>
        <a href="login.php" class="login-btn">Login</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Plan. Celebrate. Experience.</h1>
        <p>Your one-stop platform for college, family, birthday & seminar events.</p>
        <a href="services.php" class="btn">Explore Events</a>
        <a href="upcoming_events.php" class="btn">Live Events</a>
    </div>
</section>

<section class="categories">
    <h2>Our Event Categories</h2>
    <div class="card-container">

        <div class="category-card">
            <i class="fas fa-university"></i>
            <h3>College Events</h3>
            <p>Fests, cultural programs, sports meets and technical events.</p>
        </div>

        <div class="category-card">
            <i class="fas fa-users"></i>
            <h3>Family Events</h3>
            <p>Anniversaries, reunions and traditional celebrations.</p>
        </div>

        <div class="category-card">
            <i class="fas fa-birthday-cake"></i>
            <h3>Birthday Parties</h3>
            <p>Themed decorations and surprise birthday planning.</p>
        </div>

        <div class="category-card">
            <i class="fas fa-microphone"></i>
            <h3>Seminars & Conferences</h3>
            <p>Workshops, talks and corporate meetings.</p>
        </div>

    </div>
</section>

<section class="features">
    <h2>Why Choose EventEase?</h2>
    <div class="feature-grid">

        <div class="feature-card">
            <i class="fas fa-calendar-check"></i>
            <h4>Easy Event Booking</h4>
            <p>Book and manage events quickly and smoothly.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-lightbulb"></i>
            <h4>Creative Planning</h4>
            <p>Unique themes and professional event setups.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-rupee-sign"></i>
            <h4>Transparent Pricing</h4>
            <p>No hidden charges with clear cost breakdown.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-headset"></i>
            <h4>Dedicated Support</h4>
            <p>24/7 assistance for smooth coordination.</p>
        </div>

    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>