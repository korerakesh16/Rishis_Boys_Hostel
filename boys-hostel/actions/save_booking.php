<?php
include("../includes/db.php");

$room_id = $_POST['room_id'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$checkin = $_POST['checkin'];

$sql = "INSERT INTO bookings (room_id, name, phone, checkin)
        VALUES ('$room_id', '$name', '$phone', '$checkin')";

if($conn->query($sql)){
    echo "Booking Successful!";
} else {
    echo "Error!";
}
?>