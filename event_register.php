<?php
require "db_connect.php";

/* ===== GET EVENT ID ===== */
$event_id = $_GET['id'] ?? 1;

/* ===== FETCH EVENT DETAILS ===== */
$sql = "SELECT * FROM upcoming_events WHERE id='$event_id'";
$result = $conn->query($sql);

if($result->num_rows > 0){
$row = $result->fetch_assoc();

$title = $row['title'];
$description = $row['description'];
$amount = $row['price'];

}else{

$title="Event Not Found";
$description="No description available";
$amount="0";

}

/* ===== HANDLE REGISTRATION ===== */

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['name'];
$mobile=$_POST['mobile'];
$email=$_POST['email'];
$dob=$_POST['dob'];
$tshirt=$_POST['tshirt'];

$insert="INSERT INTO event_registration
(event_id,event_title,name,mobile,email,dob,tshirt_size,amount)
VALUES
('$event_id','$title','$name','$mobile','$email','$dob','$tshirt','$amount')";

if($conn->query($insert)==TRUE){

$reg_id=$conn->insert_id;

/* REDIRECT TO TICKET PAGE */

header("Location: ticket.php?id=".$reg_id);
exit();

}else{

echo "Error: ".$conn->error;

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Event Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#0f172a,#1e293b);
font-family:'Segoe UI',sans-serif;
color:white;
}

.main-container{
max-width:1100px;
margin:auto;
margin-top:60px;
margin-bottom:60px;
}

.card-box{
background:#1e293b;
padding:40px;
border-radius:20px;
box-shadow:0 10px 40px rgba(0,0,0,0.5);
}

h2{
font-weight:700;
margin-bottom:25px;
}

p{
color:#cbd5e1;
line-height:1.7;
}

.info-point{
margin-bottom:8px;
color:#94a3b8;
}

.form-label{
font-weight:600;
margin-top:20px;
margin-bottom:8px;
font-size:16px;
}

.custom-input,.custom-select{
height:70px;
font-size:18px;
padding:18px;
border-radius:12px;
background:#0f172a;
border:1px solid #334155;
color:white;
}

.custom-input::placeholder{
font-size:16px;
opacity:0.85;
}

.custom-input:focus,.custom-select:focus{
border-color:#6366f1;
box-shadow:0 0 12px rgba(99,102,241,0.4);
background:#0f172a;
color:white;
}

.payment-box{
background:#0f172a;
padding:20px;
border-radius:12px;
margin-top:25px;
border:1px solid #334155;
}

.price{
font-size:22px;
font-weight:700;
color:#38bdf8;
}

.btn-register{
height:65px;
font-size:18px;
border-radius:12px;
background:#6366f1;
border:none;
font-weight:600;
margin-top:30px;
}

.btn-register:hover{
background:#4f46e5;
}

</style>

</head>

<body>

<div class="container main-container">

<div class="row g-4">

<!-- EVENT INFO -->

<div class="col-md-6">

<div class="card-box">

<h2><?php echo $title; ?></h2>

<p>
<?php echo $description; ?>
</p>

<div class="info-point">✔ Participation Certificate</div>
<div class="info-point">✔ Event Kit</div>
<div class="info-point">✔ Safety Support</div>
<div class="info-point">✔ Professional Management</div>

</div>

</div>

<!-- REGISTRATION FORM -->

<div class="col-md-6">

<div class="card-box">

<h2>Register Now</h2>

<form method="POST">

<label class="form-label">Full Name</label>

<input type="text"
name="name"
class="form-control custom-input"
placeholder="Enter your full name"
required>


<label class="form-label">Mobile Number</label>

<input type="tel"
name="mobile"
class="form-control custom-input"
placeholder="Enter your mobile number"
required>


<label class="form-label">Email Address</label>

<input type="email"
name="email"
class="form-control custom-input"
placeholder="Enter your email address"
required>


<label class="form-label">Date of Birth</label>

<input type="date"
name="dob"
class="form-control custom-input"
required>


<label class="form-label">T-Shirt Size</label>

<select name="tshirt" class="form-select custom-select" required>

<option value="">Select your size</option>
<option value="S">Small (S)</option>
<option value="M">Medium (M)</option>
<option value="L">Large (L)</option>

</select>


<div class="payment-box">

<div>Registration Fee</div>

<div class="price">₹ <?php echo $amount; ?></div>

</div>


<button type="submit" class="btn btn-register w-100">

Pay & Confirm Registration

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>