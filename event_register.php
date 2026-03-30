<?php
require "db_connect.php";

/* ===== GET EVENT ID ===== */
$event_id = $_GET['id'] ?? 1;

/* ===== FETCH EVENT DETAILS ===== */
// Note: Using prepared statements is safer, but keeping your logic flow for consistency
$sql = "SELECT * FROM upcoming_events WHERE id='$event_id'";
$result = $conn->query($sql);

if($result && $result->num_rows > 0){
    $row = $result->fetch_assoc();
    $title = $row['title'];
    $description = $row['description'];
    $amount = $row['price'];
} else {
    $title = "Event Not Found";
    $description = "No description available at the moment. Please check back later.";
    $amount = "0";
}

/* ===== HANDLE REGISTRATION ===== */
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $tshirt = $_POST['tshirt'];

    $insert = "INSERT INTO event_registration 
               (event_id, event_title, name, mobile, email, dob, tshirt_size, amount) 
               VALUES 
               ('$event_id', '$title', '$name', '$mobile', '$email', '$dob', '$tshirt', '$amount')";

    if($conn->query($insert) == TRUE){
        $reg_id = $conn->insert_id;
        header("Location: ticket.php?id=".$reg_id);
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?> - Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg,#0f172a,#1e293b);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            min-height: 100vh;
        }

        .main-container {
            max-width: 1200px;
            margin: auto;
            padding-top: 60px;
            padding-bottom: 60px;
        }

        .card-box {
            background: #1e293b;
            padding: 45px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
            height: 100%;
            border: 1px solid #334155;
        }

        /* Large Text for Event Info */
        .event-title {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 25px;
            background: linear-gradient(to right, #6366f1, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .event-description {
            font-size: 22px; /* Increased size */
            color: #cbd5e1;
            line-height: 1.6;
            margin-bottom: 35px;
        }

        .info-list {
            margin-top: 20px;
        }

        .info-point {
            margin-bottom: 15px;
            color: #f8fafc;
            font-size: 20px; /* Increased size */
            display: flex;
            align-items: center;
        }

        .info-point span {
            color: #22c55e;
            margin-right: 15px;
            font-size: 24px;
        }

        /* Form Styles */
        .form-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            margin-top: 15px;
            margin-bottom: 8px;
            font-size: 16px;
            color: #94a3b8;
        }

        .custom-input, .custom-select {
            height: 60px;
            font-size: 17px;
            padding: 12px 20px;
            border-radius: 12px;
            background: #0f172a !important;
            border: 1px solid #334155;
            color: white !important;
        }

        .custom-input:focus, .custom-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 15px rgba(99,102,241,0.3);
        }

        .payment-box {
            background: rgba(15, 23, 42, 0.7);
            padding: 25px;
            border-radius: 16px;
            margin-top: 30px;
            border: 2px dashed #334155;
            text-align: center;
        }

        .price-label {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #94a3b8;
            margin-bottom: 5px;
        }

        .price {
            font-size: 36px;
            font-weight: 800;
            color: #38bdf8;
        }

        .btn-register {
            height: 65px;
            font-size: 20px;
            border-radius: 12px;
            background: #6366f1;
            border: none;
            font-weight: 700;
            margin-top: 25px;
            transition: transform 0.2s, background 0.2s;
        }

        .btn-register:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }

    </style>
</head>
<body>

<div class="container main-container">
    <div class="row g-5">
        
        <div class="col-lg-6">
            <div class="card-box">
                <h1 class="event-title"><?php echo $title; ?></h1>
                
                <div class="event-description">
                    <?php echo $description; ?>
                </div>

                <div class="info-list">
                    <div class="info-point"><span>✔</span> Participation Certificate</div>
                    <div class="info-point"><span>✔</span> Event Kit & Goodies</div>
                    <div class="info-point"><span>✔</span> Safety & Medical Support</div>
                    <div class="info-point"><span>✔</span> Professional Management</div>
                </div>

                <div class="payment-box d-none d-lg-block">
                    <div class="price-label">Registration Fee</div>
                    <div class="price">₹ <?php echo $amount; ?></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-box">
                <h2 class="form-title">Register Now</h2>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control custom-input" placeholder="e.g. John Doe" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="tel" name="mobile" class="form-control custom-input" placeholder="10-digit number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control custom-input" placeholder="name@example.com" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control custom-input" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">T-Shirt Size</label>
                            <select name="tshirt" class="form-select custom-select" required>
                                <option value="">Select Size</option>
                                <option value="S">Small (S)</option>
                                <option value="M">Medium (M)</option>
                                <option value="L">Large (L)</option>
                                <option value="XL">Extra Large (XL)</option>
                            </select>
                        </div>
                    </div>

                    <div class="payment-box d-lg-none">
                        <div class="price-label">Registration Fee</div>
                        <div class="price">₹ <?php echo $amount; ?></div>
                    </div>

                    <button type="submit" class="btn btn-register btn-primary w-100">
                        Pay & Confirm Registration
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>