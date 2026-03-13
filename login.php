<?php
// login.php
session_start();
require_once "db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // 🔐 Built-in Admin Login (Works even if DB is empty)
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['user_id'] = 0;
        $_SESSION['full_name'] = "Administrator";
        $_SESSION['username'] = "admin";
        $_SESSION['role'] = "admin";

        header("Location: admin_dashboard.php");
        exit();
    }

    // ===== Existing Database Login (UNCHANGED) =====
    $sql = "SELECT id, full_name, password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'customer';

            header("Location: welcome.php");
            exit();
        } else {
            $error = "❌ Incorrect password!";
        }
    } else {
        $error = "❌ No customer account found with that username!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - EventEase</title>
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
}

/* ===== HEADER ===== */
header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:#0f172a;
    border-bottom:1px solid #1f2937;
}

.logo-container img{
    height:65px;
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

/* ===== LOGIN CARD ===== */
.login-container {
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:calc(100vh - 100px);
    padding:20px;
}

.login-card {
    background:#1f2937;
    padding:40px;
    border-radius:15px;
    box-shadow:0 8px 32px rgba(0,0,0,0.5);
    width:360px;
    text-align:center;
    border:1px solid #2d3748;
}

.login-card h2 {
    font-size:28px;
    margin-bottom:25px;
    color:#3b82f6;
}

.login-card input {
    width:100%;
    padding:12px;
    margin-bottom:20px;
    border-radius:6px;
    border:1px solid #374151;
    background:#111827;
    color:#fff;
    outline:none;
    transition:0.3s;
}

.login-card input:focus {
    border-color:#3b82f6;
    box-shadow:0 0 5px #3b82f6;
}

.login-card button {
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

.login-card button:hover {
    background:#2563eb;
    transform:translateY(-2px);
}

.login-card p {
    margin-top:15px;
    font-size:14px;
    color:#cbd5e1;
}

.login-card p a {
    color:#3b82f6;
    text-decoration:none;
}

.login-card p a:hover {
    text-decoration:underline;
}

/* Error Message */
.error-msg {
    background:#b91c1c;
    color:#fff;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    font-size:14px;
}

/* FOOTER */
footer {
    background:#0f172a;
    text-align:center;
    padding:18px;
    font-size:14px;
    border-top:1px solid #1f2937;
    color:#9ca3af;
    margin-top:50px;
}

/* Responsive */
@media(max-width:480px){
    .login-card {
        width:90%;
        padding:25px;
    }

    nav {
        flex-wrap:wrap;
        justify-content:center;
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

<div class="login-container">
    <div class="login-card">
        <h2>Sign In</h2>
        <?php if($error): ?>
            <div class="error-msg"><?= $error; ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>

<footer>
    &copy; <?= date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>