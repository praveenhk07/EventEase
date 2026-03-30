<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventEase</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(
                135deg,
                #020617 0%,
                #0f172a 40%,
                #1e293b 70%,
                #020617 100%
            );
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
            flex-direction: column;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 🔵 MAIN BLUE GLOW */
        body::before{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:#3b82f6;
            filter:blur(150px);
            opacity:0.25;
            top:-120px;
            left:-120px;
            z-index:-1;
        }

        /* 🟣 EXTRA PURPLE GLOW (makes it shiny 🔥) */
        body::after{
            content:'';
            position:absolute;
            width:400px;
            height:400px;
            background:#8b5cf6;
            filter:blur(140px);
            opacity:0.2;
            bottom:-100px;
            right:-100px;
            z-index:-1;
        }

        .header-container {
            text-align: center;
            margin-bottom: 40px;
        }

        .uni-heading {
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 800;
            margin-bottom: 5px;
            font-size: 1.4rem;
            text-shadow: 0 0 10px rgba(255,255,255,0.2);
        }

        .sub-heading {
            color: #3b82f6;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .content-area {
            text-align: center;
            max-width: 800px;
            width: 100%;
        }

        h1 {
            color: #ffffff;
            font-size: 3rem;
            margin-bottom: 30px;
            font-weight: 800;
            text-shadow: 0 0 15px rgba(59,130,246,0.4);
        }

        .team-section {
            margin-top: 20px;
            margin-bottom: 40px;
            padding: 20px;
            border-top: 1px solid #1f2937;
            border-bottom: 1px solid #1f2937;
        }

        .team-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #9ca3af;
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .team-names {
            font-size: 1.2rem;
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 1px;
        }

        .team-details {
            font-size: 1.1rem;
            color: #d1d5db;
            font-weight: 600;
            line-height: 1.6;
        }

        .college-logo {
            width: 120px;
            margin: 20px 0;
            filter: drop-shadow(0 6px 20px rgba(59,130,246,0.5));
        }

        .enter-btn {
            display: inline-block;
            background: linear-gradient(135deg,#3b82f6,#8b5cf6);
            color: #ffffff;
            padding: 18px 60px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: 0.3s;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.5);
        }

        .enter-btn:hover {
            transform: scale(1.07);
            box-shadow: 0 15px 40px rgba(139, 92, 246, 0.6);
        }

    </style>
</head>

<body>

    <div class="header-container">
        <h1 class="uni-heading">University of Visvesvaraya College of Engineering</h1>
        <p class="sub-heading">K R Circle, Bengaluru - 560001</p>
        
        <img src="images/UVCE_logo.jpeg" alt="UVCE Logo" class="college-logo">
        
        <h1 class="uni-heading">Department of Computer Science & Engineering</h1>
    </div>

    <div class="content-area">
        <h3 class="sub-heading">Mini Project on <br> Web Programming Lab (6th Sem B.Tech (ISE))</h3>
        <br>
        
        <h1 class="uni-heading">Event Management System</h1>
        
        <div class="team-section">
            <p class="team-label">By</p>
            <p class="team-names">K Anish Kumar (U25UV23T064024)</p>
            <p class="team-names">Praveen Hanamant Kori (U25UV23T064043)</p>
            <p class="team-details">6th Sem B.Tech (ISE), UVCE, Bengaluru </p>
            <br><br>
            <p class="team-names">Under the guidance of:</p>
            <p class="team-names">Dr. H S Vimala</p>
            <p class="team-names">Department of CSE, UVCE, Bengaluru</p>
        </div>

        <a href="index.php" class="enter-btn">Get Started</a>
    </div>

</body>
</html>