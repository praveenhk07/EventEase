<?php
session_start();
require_once "db_connect.php"; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $email     = trim($_POST['email']);
    $contact   = trim($_POST['contact']);
    $password  = trim($_POST['password']);
    $confirm   = trim($_POST['confirm_password']);
    $role      = 'customer'; // Fixed role

    if ($password !== $confirm) {
        $message = "❌ Passwords do not match!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name, username, email, contact, password, role) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $full_name, $username, $email, $contact, $hashed_password, $role);

        if ($stmt->execute()) {
            $message = "✅ Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = "❌ Error: The email is already existed";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - EventEase</title>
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
    color:#fff;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* ===== HEADER ===== */
header {
    width:100%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:#0f172a;
    border-bottom:1px solid #1f2937;
}

header .logo-container img{
    height:65px;
    width:auto;
}

header nav a {
    color:#cbd5e1;
    text-decoration:none;
    margin-left:25px;
    font-size:14px;
    transition:0.3s;
}

header nav a:hover {
    color:#3b82f6;
}

/* ===== REGISTRATION CARD ===== */
.register-container {
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:60px 20px;
}

.register-card {
    background:#1f2937;
    padding:35px 30px;
    border-radius:15px;
    box-shadow:0 8px 32px rgba(0,0,0,0.5);
    width:360px; /* medium size */
    text-align:center;
    border:1px solid #2d3748;
}

.register-card h2 {
    font-size:26px;
    margin-bottom:25px;
    color:#3b82f6;
}

/* Inputs */
.register-card input {
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border-radius:6px;
    border:1px solid #374151;
    background:#111827;
    color:#fff;
    outline:none;
    transition:0.3s;
}

.register-card input:focus {
    border-color:#3b82f6;
    box-shadow:0 0 5px #3b82f6;
}

/* Button */
.register-card button {
    width:100%;
    padding:12px;
    background:#3b82f6;
    border:none;
    border-radius:6px;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.register-card button:hover {
    background:#2563eb;
    transform:translateY(-2px);
}

/* Message */
.message {
    margin-bottom:15px;
    padding:10px;
    border-radius:6px;
    font-size:14px;
}

.message.error {
    background:#b91c1c;
    color:#fff;
}

.message.success {
    background:#16a34a;
    color:#fff;
}

/* Links */
.register-card p {
    margin-top:12px;
    font-size:14px;
    color:#cbd5e1;
}

.register-card p a {
    color:#3b82f6;
    text-decoration:none;
}

.register-card p a:hover {
    text-decoration:underline;
}

/* ===== FOOTER ===== */
footer {
    background:#0f172a;
    text-align:center;
    padding:18px;
    font-size:14px;
    border-top:1px solid #1f2937;
    color:#9ca3af;
}

/* Responsive */
@media(max-width:480px){
    .register-card {
        width:90%;
        padding:25px;
    }

    header {
        flex-direction:column;
        align-items:flex-start;
        padding:15px 20px;
    }

    header nav {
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
        <a href="login.php">Login</a>
    </nav>
</header>

<div class="register-container">
    <div class="register-card">
        <h2>Create an Account</h2>

        <?php if($message): ?>
            <div class="message <?= strpos($message,'✅')!==false ? 'success':'error' ?>">
                <?= $message; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="contact" placeholder="Contact Number" pattern="[0-9]{10}" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<footer>
    &copy; <?= date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>