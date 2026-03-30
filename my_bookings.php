<?php
session_start();
require "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM booked_events WHERE user_id = ? ORDER BY event_date ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - EventEase</title>

    <style>
        /* ===== General Styles ===== */
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background:#111827;color:white;font-size:20px;}

        /* ===== Header ===== */
        header{
            background:#0f172a;
            padding:20px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom: 1px solid #1e293b;
        }
        .logo-container img{height:70px;}
        nav a{color:white;margin:0 15px;font-size:18px;text-decoration:none;transition: 0.3s;}
        nav a:hover{color: #3b82f6;}
        .logout-btn{background:#ef4444;padding:10px 20px;border-radius:25px; color: white !important;}
        .logout-btn:hover{background:#dc2626;}

        /* ===== Container ===== */
        .container{max-width:1600px;margin:60px auto;padding:40px;}
        h2{text-align:center;font-size:42px;margin-bottom:30px;}

        /* ===== Table ===== */
        table{width:100%;border-collapse:collapse;background:#1f2937;font-size:20px;border-radius:15px;overflow:hidden;}
        th,td{padding:18px;text-align:left;}
        th{background:#3b82f6;}
        tr:hover{background:#273549;}
        
        .btn-view{
            padding:10px 18px;
            background:#3b82f6;
            border:none;
            border-radius:20px;
            color:white;
            cursor:pointer;
            font-size:16px;
            transition: 0.3s;
        }
        .btn-view:hover{background:#2563eb;}

        /* ===== Receipt Card (Modal) ===== */
        .print-card{
            display:none;
            position:fixed;
            top:50%;left:50%;
            transform:translate(-50%,-50%);
            background:linear-gradient(135deg,#1f2937,#0f172a);
            color:white;
            padding:40px;
            width:550px;
            border-radius:20px;
            z-index:1000;
            box-shadow:0 0 50px rgba(0,0,0,0.8);
            border: 1px solid #374151;
        }
        .print-card h2{text-align:center;margin-bottom:20px; color:#60a5fa; font-size: 28px;}
        .print-card img{height:60px;display:block;margin:0 auto 20px;}
        .ticket-row{margin:10px 0;border-bottom:1px solid #374151;padding-bottom:8px; display: flex; justify-content: space-between;}
        .ticket-label{color:#9ca3af;font-size:14px; text-transform: uppercase; letter-spacing: 1px;}
        .ticket-value{font-size:18px;font-weight:bold;}
        
        .status-badge{padding:5px 12px;border-radius:15px;font-size:14px; font-weight: bold;}
        .status-Pending{background:#facc15;color:black;}
        .status-Confirmed{background:#22c55e;color:white;}
        .status-Cancelled{background:#ef4444;color:white;}
        
        .company-info{margin-top:20px;font-size:13px;color:#9ca3af;text-align:center; line-height: 1.5;}

        /* Overlay */
        .overlay{
            display:none;
            position:fixed;
            top:0;left:0;
            width:100%;height:100%;
            background:rgba(0,0,0,0.8);
            backdrop-filter: blur(4px);
            z-index: 999;
        }

        .ticket-buttons{text-align:center;margin-top:25px;}
        .ticket-buttons button{
            margin:5px;
            padding:12px 25px;
            border:none;
            border-radius:10px;
            cursor:pointer;
            font-weight: bold;
        }
        .print-btn{background:#22c55e;color:white;}
        .close-btn{background:#4b5563;color:white;}

        footer{text-align:center;padding:20px;margin-top:40px;color:#9ca3af;}

        /* ===== Print Styles ===== */
        @media print {
            body * { visibility: hidden; } 
            #printCard, #printCard * { visibility: visible; }
            #printCard {
                position: absolute;
                top: 0; left: 0;
                width: 100%;
                transform: none;
                box-shadow: none;
                background: white !important;
                color: black !important;
            }
            .ticket-row { border-bottom: 1px solid #ddd !important; }
            .ticket-label { color: #555 !important; }
            .ticket-value { color: black !important; }
            .ticket-buttons, .overlay, header, footer { display: none !important; }
        }
    </style>

    <script>
        function showDetails(data){
            document.getElementById('overlay').style.display='block';
            document.getElementById('printCard').style.display='block';

            document.getElementById('details').innerHTML = `
                <h2>Event Request Receipt</h2>
                <div class="ticket-row">
                    <span class="ticket-label">Event Type</span>
                    <span class="ticket-value">${data.event_type}</span>
                </div>
                <div class="ticket-row">
                    <span class="ticket-label">Event Date</span>
                    <span class="ticket-value">${data.event_date}</span>
                </div>
                <div class="ticket-row">
                    <span class="ticket-label">Time Slot</span>
                    <span class="ticket-value">${data.time}</span>
                </div>
                <div class="ticket-row">
                    <span class="ticket-label">Location</span>
                    <span class="ticket-value">${data.location}</span>
                </div>
                <div class="ticket-row">
                    <span class="ticket-label">Total Guests</span>
                    <span class="ticket-value">${data.guests}</span>
                </div>
                <div class="ticket-row">
                    <span class="ticket-label">Estimated Budget</span>
                    <span class="ticket-value">₹${data.budget}</span>
                </div>
                <div class="ticket-row">
                    <span class="ticket-label">Booking Status</span>
                    <span class="ticket-value">
                        <span class="status-badge status-${data.status}">${data.status}</span>
                    </span>
                </div>
                <div class="company-info">
                    <strong>Room No - 119</strong><br>
                    EventEase Corporate Hub<br>
                    UVCE Boys Hostel<br>
                    Near Central College Metro Station<br>
                    Bengaluru, Karnataka – 560001<br>
                    <em>"Making Your Events Memorable"</em>
                </div>
            `;
        }

        function closeCard(){
            document.getElementById('overlay').style.display='none';
            document.getElementById('printCard').style.display='none';
        }

        function printCard(){
            window.print();
        }
    </script>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="images/logo.png" alt="EventEase Logo">
    </div>

    <nav>
        <a href="welcome.php">Dashboard</a>
        <a href="services.php">Events</a>
        <a href="upcoming_events.php">Live Events</a>
        <a href="contact.php">Contact</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>My Bookings</h2>

    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($bookings as $b): 
                $time = $b['start_hour'].":".str_pad($b['start_min'],2,'0',STR_PAD_LEFT)." ".$b['start_ampm'].
                " - ".$b['end_hour'].":".str_pad($b['end_min'],2,'0',STR_PAD_LEFT)." ".$b['end_ampm'];
            ?>
            <tr>
                <td><?= htmlspecialchars($b['event_type']) ?></td>
                <td><?= htmlspecialchars($b['event_date']) ?></td>
                <td><?= htmlspecialchars($time) ?></td>
                <td>
                    <span class="status-badge status-<?= $b['status'] ?>"><?= $b['status'] ?></span>
                </td>
                <td>
                    <button class="btn-view" onclick='showDetails(<?= json_encode([
                        "event_type"=>$b["event_type"],
                        "event_date"=>$b["event_date"],
                        "time"=>$time,
                        "location"=>$b["location"],
                        "guests"=>$b["guests"],
                        "budget"=>$b["budget"],
                        "status"=>$b["status"]
                    ]) ?>)'>View Receipt</button>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if(empty($bookings)): ?>
            <tr>
                <td colspan="5" style="text-align:center; padding: 50px;">No bookings found. <a href="book_event.php" style="color:#3b82f6;">Book your first event!</a></td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="overlay" class="overlay" onclick="closeCard()"></div>

<div id="printCard" class="print-card">
    <img src="images/logo.png" alt="Logo">
    <div id="details"></div>

    <div class="ticket-buttons">
        <button class="print-btn" onclick="printCard()">Print Receipt</button>
        <button class="close-btn" onclick="closeCard()">Close</button>
    </div>
</div>

<footer>
    © <?php echo date("Y"); ?> EventEase | All Rights Reserved
</footer>

</body>
</html>