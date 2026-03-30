<?php
require "db_connect.php";

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM event_registration WHERE id=$id";
$result = $conn->query($sql);

if($result->num_rows > 0){
    $row = $result->fetch_assoc();

    echo "<h2 style='color:green;'>✅ Valid Ticket</h2>";
    echo "Name: ".$row['name']."<br>";
    echo "Event: ".$row['event_title']."<br>";
    echo "Mobile: ".$row['mobile']."<br>";
}else{
    echo "<h2 style='color:red;'>❌ Invalid Ticket</h2>";
}
?>