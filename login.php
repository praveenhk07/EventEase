<?php
session_start();
require_once "db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "admin" && $password === "admin123") {
        $_SESSION['user_id'] = 0;
        $_SESSION['full_name'] = "Administrator";
        $_SESSION['username'] = "admin";
        $_SESSION['role'] = "admin";
        header("Location: admin_dashboard.php");
        exit();
    }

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
            $error = "Incorrect password";
        }
    } else {
        $error = "User not found";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - EventEase</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{
    background:#111827;
}

/* HEADER SAME */
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:#020617;
    border-bottom:1px solid #1e293b;
}
.logo-container img{height:65px;}
nav a{color:#cbd5e1;text-decoration:none;margin-left:25px;font-size:21px;}
nav a:hover{color:#3b82f6;}

/* MAIN CARD */
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:calc(100vh - 80px);
}

.card{
    display:flex;
    width:850px;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
}

/* LEFT PANEL */
.left{
    flex:1;
    padding:40px;
    background:linear-gradient(180deg,#1e293b,#111827);
    color:#fff;
}

.left h1{
    font-size:38px;
    margin-top:80px;
}

.left p{
    margin-top:20px;
    font-size:16px;
    line-height:1.6;
}

/* RIGHT PANEL */
.right{
    flex:1;
    background:#1f2937;
    padding:40px;
}

.right h2{
    font-size:32px;
    color:#3b82f6;
}

.right p{
    font-size:21px;
    margin:10px 0 25px;
    color:#9ca3af;
}

.input-box{
    margin-bottom:20px;
}

.input-box label{
    font-size:20px;
    color:#cbd5e1;
}

.input-box input{
    width:100%;
    padding:12px;
    margin-top:5px;
    border-radius:6px;
    border:1px solid #374151;
    background:#111827;
    color:#fff;
    font-size:20px;
}

.login-btn{
    width:100%;
    padding:12px;
    background:#3b82f6;
    border:none;
    border-radius:6px;
    color:#fff;
    font-size:16px;
    margin-top:10px;
    cursor:pointer;
}

.login-btn:hover{background:#2563eb;}

.options{
    display:flex;
    justify-content:space-between;
    font-size:20px;
    margin-top:15px;
}

.options a{color:#60a5fa;text-decoration:none;}

.error{
    background:#ef4444;
    color:#fff;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
}

footer{
    background:#020617;
    text-align:center;
    padding:18px;
    font-size:14px;
    color:#9ca3af;
}

</style>
</head>
<body>

<header>
    <div class="logo-container">
        <img src="images/logo.png">
    </div>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Events</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<div class="container">

    <div class="card">

        <div class="left">
            <h1>Welcome to EventEase</h1>
            <p>Plan, book and manage your events with ease. Enjoy seamless experience and exclusive features tailored for you.</p>
        </div>

        <div class="right">
            <h2>Login</h2>
            <p>Login to continue your journey</p>

            <?php if($error): ?>
                <div class="error"><?= $error; ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button class="login-btn" type="submit">LOGIN</button>
            </form>

            <div class="options">
                <span>New User? <a href="register.php">Signup</a></span>
                <a href="#">Forgot password?</a>
            </div>
        </div>

    </div>

</div>

<footer>
    &copy; <?= date("Y"); ?> EventEase. All Rights Reserved.
</footer>

</body>
</html>
