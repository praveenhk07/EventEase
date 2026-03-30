<?php // index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">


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
    padding:20px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #1f2937;
}

.logo-container img{
    height:70px;
}

nav a{
    color:white;
    text-decoration:none;
    margin:0 18px;
    font-size:21px;
    font-weight:600;
    transition:0.3s;
}

nav a:hover{
    color:#3b82f6;
}

.login-btn{
    background:#3b82f6;
    padding:10px 24px;
    border-radius:30px;
}

/* ===== HERO SECTION (FIXED) ===== */
.hero{
    background:linear-gradient(rgba(0,0,0,0.75),rgba(0,0,0,0.75)),
url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30');
    background-size:cover;
    background-position:center;
    height:95vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:40px 20px;
}

.hero-content{
    max-width:750px;
}

/* MAIN TITLE */
.hero-content h1{
    font-size:72px;
    font-weight:900;
    margin-bottom:15px;
}

/* SUBHEADING */
.hero-content h2{
    font-size:28px;
    color:#3b82f6;
    margin-bottom:25px;
}

/* DESCRIPTION */
.hero-content p{
    font-size:29px;
    color:#d1d5db;
    line-height:1.8;
    margin-bottom:100px;   /* 🔥 increased space */
}

/* BUTTON CONTAINER */
.hero-buttons{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    margin-top:30px; /* 🔥 pushes buttons further down */
}

/* BUTTONS */
.btn{
    padding:20px 40px;
    border-radius:40px;
    font-size:21px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
}

/* PRIMARY */
.primary{
    background:#3b82f6;
    color:white;
}

.primary:hover{
    background:#2563eb;
    transform:translateY(-4px);
}

/* SECONDARY */
.secondary{
    border:2px solid #3b82f6;
    color:#3b82f6;
}

.secondary:hover{
    background:#3b82f6;
    color:white;
    transform:translateY(-4px);
}

/* ===== CATEGORIES ===== */
.categories{
    padding:100px 40px;
    text-align:center;
}

.categories h2{
    font-size:36px;
    margin-bottom:70px;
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
    padding:50px 35px;
    border-radius:20px;
    border:1px solid #2d3748;
    transition:0.3s;
}

.category-card i{
    font-size:45px;
    color:#3b82f6;
    margin-bottom:20px;
}

.category-card:hover{
    transform:translateY(-10px);
}

/* ===== FEATURES ===== */
.features{
    padding:100px 40px;
    text-align:center;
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
    border:1px solid #2d3748;
}

.feature-card i{
    font-size:36px;
    color:#3b82f6;
    margin-bottom:10px;
}

/* ===== FOOTER ===== */
footer{
    background:#0f172a;
    text-align:center;
    padding:20px;
    margin-top:50px;
    color:#9ca3af;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){

header{
    flex-direction:column;
}

.hero-content h1{
    font-size:42px;
}

.hero-content h2{
    font-size:22px;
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
        <a href="upcoming_events.php">Events</a>
        <a href="contact.php">Contact</a>
        <a href="login.php" class="login-btn">Login</a>
    </nav>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">

        <h1 style="color:lightblue">EventEase</h1>

        <p><b>
            All-in-one platform to organize and experience events 
            from college fests to family celebrations with ease</b>
        </p>

        <div class="hero-buttons">
            <a href="services.php" class="btn primary"> Explore Services
            <a href="upcoming_events.php" class="btn primary">Register for Events </a>
        </div>

    </div>
</section>

<!-- CATEGORIES -->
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
            <p>Anniversaries and family celebrations.</p>
        </div>

        <div class="category-card">
            <i class="fas fa-birthday-cake"></i>
            <h3>Birthday Parties</h3>
            <p>Memorable birthday celebrations.</p>
        </div>

        <div class="category-card">
            <i class="fas fa-microphone"></i>
            <h3>Seminars</h3>
            <p>Workshops and conferences.</p>
        </div>

    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <h2>Why Choose EventEase?</h2><br><br>

    <div class="feature-grid">

        <div class="feature-card">
            <i class="fas fa-calendar-check"></i>
            <h4>Easy Booking</h4>
            <p>Quick and simple event management.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-lightbulb"></i>
            <h4>Creative Ideas</h4>
            <p>Unique themes and planning.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-rupee-sign"></i>
            <h4>Clear Pricing</h4>
            <p>No hidden charges.</p>
        </div>

        <div class="feature-card">
            <i class="fas fa-headset"></i>
            <h4>Support</h4>
            <p>24/7 assistance.</p>
        </div>

    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>