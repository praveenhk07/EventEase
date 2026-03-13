<?php
require "db_connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact - EventEase</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* ===== BODY (MATCHING ALL PAGES) ===== */
body{
    background-color:#111827;   /* Same as other pages */
    color:#e5e7eb;
}

/* ===== HEADER ===== */
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 60px;
    background-color:#0f172a;   /* Same header color */
    border-bottom:1px solid #1f2937;
}

/* Logo only */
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
}

/* ===== MAIN ===== */
main{
    max-width:1100px;
    margin:80px auto;
    padding:0 20px;
}

.section-wrapper{
    display:flex;
    gap:50px;
    background:#1f2937;   /* Matching card background */
    padding:50px;
    border-radius:14px;
    border:1px solid #2d3748;
}

/* LEFT PANEL */
.contact-info{
    flex:1;
}

.contact-info h2{
    font-size:28px;
    margin-bottom:20px;
    color:#ffffff;
}

.contact-info p{
    font-size:15px;
    line-height:1.8;
    color:#cbd5e1;
    margin-bottom:25px;
}

.info-box{
    margin-bottom:15px;
    font-size:15px;
}

/* ADDRESS */
.address-box{
    margin-top:30px;
    padding-top:20px;
    border-top:1px solid #374151;
    font-size:14px;
    line-height:1.7;
    color:#9ca3af;
}

/* RIGHT FORM (BIGGER) */
form{
    flex:1.3;
    display:flex;
    flex-direction:column;
    gap:22px;
}

label{
    font-size:14px;
    color:#cbd5e1;
}

input, textarea{
    width:100%;
    padding:14px;
    margin-top:8px;
    background:#111827;
    border:1px solid #374151;
    border-radius:8px;
    color:#fff;
    font-size:15px;
}

input:focus, textarea:focus{
    outline:none;
    border-color:#3b82f6;
}

textarea{
    min-height:150px;
    resize:vertical;
}

button{
    background:#3b82f6;
    color:#fff;
    padding:14px;
    border:none;
    border-radius:8px;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#2563eb;
}

/* SUCCESS MESSAGE */
.message{
    margin-top:25px;
    padding:14px;
    border-radius:8px;
    font-size:14px;
}

.success{
    background:#064e3b;
    border:1px solid #10b981;
    color:#d1fae5;
}

.error{
    background:#7f1d1d;
    border:1px solid #ef4444;
    color:#fee2e2;
}

/* ===== FOOTER (SMALL + MATCHING) ===== */
footer{
    margin-top:60px;
    padding:10px 20px;
    background:#0f172a;   /* Same as header */
    border-top:1px solid #1f2937;
    text-align:center;
    font-size:12px;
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
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Events</a>
        <a href="contact.php">Contact</a>
        <a href="login.php" class="login-btn">Login</a>
    </nav>
</header>

<main>
<div class="section-wrapper">

<div class="contact-info">
    <h2>Get in Touch</h2>
    <p>
        EventEase assists with event registrations, corporate collaborations,
        private bookings, and general inquiries. Our professional support team
        ensures fast and reliable communication.
    </p>

    <div class="info-box"><strong>Email:</strong> support@eventease.com</div>
    <div class="info-box"><strong>Phone:</strong> +91 9876543210</div>

    <div class="address-box">
        <strong>Office Address:</strong><br>
     Room No 119, First Floor <br>
            EventEase Corporate Hub <br>
            UVCE Boys Hostel <br>
            Near Central College Metro Station <br>
            Bengaluru, Karnataka – 560001 <br>
            India
    </div>
</div>

<form method="post" action="contact.php">
    <label>Full Name
        <input type="text" name="name" required>
    </label>

    <label>Email Address
        <input type="email" name="email" required>
    </label>

    <label>Your Message
        <textarea name="message" required></textarea>
    </label>

    <button type="submit">Submit Inquiry</button>
</form>

</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        echo "<div class='message success'>Thank you $name, your message has been submitted successfully.</div>";
    } else {
        echo "<div class='message error'>Error saving message. Please try again.</div>";
    }

    $stmt->close();
    $conn->close();
}
?>
</main>

<footer>
&copy; <?php echo date("Y"); ?> EventEase
</footer>

</body>
</html>