<?php
$conn = new mysqli("localhost", "root", "", "event_db");
$result = $conn->query("SELECT * FROM upcoming_events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>EventEase - Discover Events</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f172a;
            color: white;
            margin: 0;
            padding: 0;
        }

        /* ===== HEADER ===== */
        header {
            background: #0f172a;
            padding: 15px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #1f2937;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .logo-container img {
            height: 55px;
            width: auto;
        }

        nav a {
            color: #cbd5e1;
            text-decoration: none;
            margin-left: 30px;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: #6366f1;
        }

        .login-btn {
            background: #6366f1;
            padding: 8px 18px;
            border-radius: 6px;
            color: white !important;
        }

        .login-btn:hover {
            background: #4f46e5;
        }

        /* ===== HERO ===== */
        .hero {
            height: 85vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('https://images.pexels.com/photos/1190297/pexels-photo-1190297.jpeg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding-top: 90px;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: 700;
        }

        .hero p {
            font-size: 18px;
            color: #e2e8f0;
        }

        /* ===== EVENTS ===== */
        .event-section {
            background: #111827;
            padding: 80px 0;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 50px;
        }

        .event-card {
            background: #1f2937;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.4s ease;
            border: 1px solid transparent;
            height: 100%;
        }

        .event-card:hover {
            transform: translateY(-8px);
            border: 1px solid #6366f1;
            box-shadow: 0 0 25px rgba(99,102,241,0.4);
        }

        .event-img {
            height: 220px;
            object-fit: cover;
        }

        .btn-custom {
            background: #6366f1;
            border: none;
        }

        .btn-custom:hover {
            background: #4f46e5;
        }

        footer {
            background: #0f172a;
            text-align: center;
            padding: 20px;
            border-top: 1px solid #1f2937;
            color: #94a3b8;
        }
    </style>
</head>

<body>

<!-- ===== HEADER ===== -->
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

<!-- ===== HERO ===== -->
<div class="hero">
    <div class="container">
        <h1>Find Your Next Experience</h1>
        <p>Concerts • Tech Conferences • Festivals • Private Events</p>
    </div>
</div>

<!-- ===== EVENTS SECTION ===== -->
<section class="event-section">
    <div class="container">
        <h2 class="section-title text-center">Upcoming Events</h2>

        <div class="row g-4">

<?php
$images = [
    "https://images.pexels.com/photos/2263436/pexels-photo-2263436.jpeg",
    "https://images.pexels.com/photos/2774556/pexels-photo-2774556.jpeg",
    "https://images.pexels.com/photos/167636/pexels-photo-167636.jpeg",
    "https://images.pexels.com/photos/976866/pexels-photo-976866.jpeg"
];

$i = 0;

while($row = $result->fetch_assoc()) {
    $img = $images[$i % count($images)];
    $i++;
?>

            <div class="col-md-4">
                <div class="event-card">

                    <img src="<?php echo $img; ?>" class="w-100 event-img">

                    <div class="p-4">
                        <h5 class="fw-bold">
                            <?php echo $row['title']; ?>
                        </h5>

                        <p class="text-secondary small">
                            <?php echo $row['event_date']; ?> • 
                            <?php echo $row['event_time']; ?>
                        </p>

                        <p class="text-secondary small">
                            <?php echo $row['venue']; ?>
                        </p>

                        <a href="event_register.php?id=<?php echo $row['id']; ?>"
                           class="btn btn-custom text-white w-100 mt-3">
                           Register Now
                        </a>
                    </div>

                </div>
            </div>

<?php } ?>

        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    © <?php echo date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>