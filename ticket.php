<?php
require "db_connect.php";

// ✅ Validate ID
if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Invalid Ticket ID");
}

$id = intval($_GET['id']); // सुरक्षा

// ✅ Fetch data
$sql = "SELECT * FROM event_registration WHERE id=$id";
$result = $conn->query($sql);

if($result->num_rows == 0){
    die("Ticket Not Found");
}

$row = $result->fetch_assoc();

// ✅ QR DATA (THIS IS THE MAIN CHANGE)
$qrData = "EventEase Ticket\n".
          "------------------\n".
          "Ticket ID: EVT".$row['id']."\n".
          "Name: ".$row['name']."\n".
          "Email: ".$row['email'];
?>
<!DOCTYPE html>
<html>
<head>
<title>EventEase Ticket</title>

<style>
body{
    font-family:Segoe UI;
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.ticket{
    width:760px;
    background:#111827;
    border-radius:18px;
    overflow:hidden;
    display:flex;
    box-shadow:0 15px 40px rgba(0,0,0,0.5);
    color:white;
}

.ticket-left{
    width:65%;
    padding:30px;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:20px;
}
.logo img{
    height:50px;
}
.logo h2{
    margin:0;
    color:#38bdf8;
}

.event-title{
    font-size:24px;
    font-weight:700;
    margin-bottom:8px;
}
.ticket-id{
    font-size:13px;
    color:#9ca3af;
    margin-bottom:18px;
}

.details-card{
    background:#1e293b;
    padding:18px;
    border-radius:12px;
    margin-top:10px;
    border:1px solid #334155;
}
.info-table{
    width:100%;
    border-collapse:collapse;
}
.info-table td{
    padding:7px 5px;
    font-size:14px;
}
.label{
    font-weight:600;
    color:#cbd5f5;
    width:40%;
}
.value{
    color:#e5e7eb;
}

.price{
    margin-top:12px;
    font-size:18px;
    font-weight:700;
    color:#22c55e;
}

.safety{
    margin-top:18px;
    background:#1e293b;
    padding:15px;
    border-radius:12px;
    border:1px solid #334155;
}
.safety h4{
    margin-bottom:8px;
    font-size:14px;
    color:#38bdf8;
}
.safety ul{
    padding-left:18px;
    margin:0;
}
.safety li{
    font-size:12px;
    margin-bottom:4px;
    color:#cbd5e1;
}

.ticket-right{
    width:35%;
    background:#2563eb;
    padding:25px;
    text-align:center;
    display:flex;
    flex-direction:column;
    justify-content:center;
}
.entry{
    font-size:22px;
    font-weight:700;
    margin-bottom:10px;
}
.event-name{
    font-size:18px;
    margin-bottom:18px;
}

.qr img{
    width:130px;
    height:130px;
    background:white;
    padding:6px;
    border-radius:8px;
}

.print-btn{
    margin-top:20px;
    padding:10px 18px;
    background:#111827;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.print-btn:hover{
    background:#000;
}

.footer{
    font-size:12px;
    margin-top:15px;
    opacity:0.85;
}
</style>
</head>

<body>

<div class="ticket">

<div class="ticket-left">

<div class="logo">
    <img src="images/logo.png">
    <h2>EventEase</h2>
</div>

<div class="event-title"><?php echo $row['event_title']; ?></div>
<div class="ticket-id">Ticket ID : EVT<?php echo $row['id']; ?></div>

<div class="details-card">
<table class="info-table">
<tr><td class="label">Full Name</td><td class="value"><?php echo $row['name']; ?></td></tr>
<tr><td class="label">Email</td><td class="value"><?php echo $row['email']; ?></td></tr>
<tr><td class="label">Mobile</td><td class="value"><?php echo $row['mobile']; ?></td></tr>
<tr><td class="label">Date of Birth</td><td class="value"><?php echo $row['dob']; ?></td></tr>
<tr><td class="label">T-Shirt Size</td><td class="value"><?php echo $row['tshirt_size']; ?></td></tr>
<tr><td class="label">Registration Date</td><td class="value"><?php echo $row['registration_date']; ?></td></tr>
</table>

<div class="price">Amount Paid : ₹ <?php echo $row['amount']; ?></div>
</div>

<div class="safety">
<h4>Environmental & Safety Guidelines</h4>
<ul>
<li>Avoid single-use plastics.</li>
<li>Use recycling bins at the venue.</li>
<li>Follow event staff instructions.</li>
<li>Maintain cleanliness of surroundings.</li>
<li>Emergency medical support available.</li>
</ul>
</div>

</div>

<div class="ticket-right">

<div class="entry">ENTRY PASS</div>
<div class="event-name"><?php echo $row['event_title']; ?></div>

<!-- ✅ FINAL QR -->
<div class="qr">
<img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo urlencode($qrData); ?>">
</div>

<button onclick="window.print()" class="print-btn">Print Ticket</button>
<div class="footer">Show this ticket at entry gate</div>

</div>

</div>

</body>
</html>

<style>
@media print {
body{ background:#0f172a !important; }

.ticket{
    background:#111827 !important;
    color:white !important;
    box-shadow:none;
}

.details-card,
.safety{
    background:#1e293b !important;
}

.ticket-right{
    background:#2563eb !important;
}

.print-btn{
    display:none;
}

*{
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}
}
</style>