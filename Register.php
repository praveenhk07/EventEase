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
    $role      = 'customer';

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
            $message = "❌ Error: The email or username may already exist";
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
/* RESET */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }

/* BODY */
body {
    background:#0f172a;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* HEADER */
header {
    width:100%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:#0f172a;
    border-bottom:1px solid #1f2937;
}

header .logo-container img {
    height:70px;
    width:auto;
}

header nav a {
    color:#cbd5e1;
    text-decoration:none;
    margin-left:25px;
    font-size:16px;
    font-weight:500;
    transition:0.3s;
}

header nav a:hover { color:#3b82f6; }

/* MAIN CONTENT */
.main-content {
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px 0;
}

/* CARD */
.register-container {
    display:flex;
    width:800px;
    background:#1e293b;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 12px 40px rgba(0,0,0,0.7);
}

/* LEFT */
.register-left {
    flex:1;
    background:linear-gradient(135deg, #2563eb, #3b82f6);
    color:white;
    padding:40px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.register-left h2 { font-size:35px; margin-bottom:15px; }
.register-left p { font-size:18px; line-height:1.5; }

/* RIGHT FORM */
.register-right {
    flex:1;
    background:#111827;
    padding:40px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.register-right h2 { font-size:28px; margin-bottom:25px; color:#60a5fa; }

.register-right form { display:flex; flex-direction:column; }

.register-right input {
    margin-bottom:20px;
    padding:15px;
    border-radius:8px;
    border:none;
    outline:none;
    font-size:19px;
    background:#1f2937;
    color:white;
}

.register-right input:focus { border:2px solid #3b82f6; }

.register-right button {
    padding:15px;
    background:#3b82f6;
    color:white;
    font-size:16px;
    font-weight:600;
    border:none;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

.register-right button:hover { background:#2563eb; }

/* MESSAGE */
.message {
    margin-bottom:15px;
    padding:12px;
    border-radius:8px;
    font-size:15px;
    font-weight:500;
}

.message.success { background:#16a34a; color:white; }
.message.error { background:#b91c1c; color:white; }

/* LINKS */
.register-right p {
    margin-top:10px;
    font-size:19px;
    color:#cbd5e1;
}

.register-right p a {
    color:#3b82f6;
    text-decoration:none;
    font-weight:500;
}

.register-right p a:hover { text-decoration:underline; }

/* RESPONSIVE */
@media(max-width:768px){
    .register-container { flex-direction:column; width:90%; }
    .register-left, .register-right{ padding:25px; }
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

<div class="main-content">
    <div class="register-container">

        <!-- LEFT -->
        <div class="register-left">
            <h2>Sign up for EventEase</h2>
            <p>Plan, book, and manage your events with ease. Enjoy a seamless experience and exclusive features tailored for you.</p>
        </div>

        <!-- RIGHT FORM -->
        <div class="register-right">
            <h2>Create Your Account</h2>

            <?php if(!empty($message)): ?>
                <div class="message <?= strpos($message,'✅')!==false ? 'success':'error' ?>">
                    <?= $message; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">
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
</div>

</body>
</html>