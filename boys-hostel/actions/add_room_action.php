<?php
include("../includes/db.php");

$type=$_POST['room_type'];
$sharing=$_POST['sharing_type'];
$rent=$_POST['rent'];
$facilities=$_POST['facilities'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../assets/images/".$image);

$conn->query("INSERT INTO rooms(room_type,sharing_type,rent,facilities,image)
VALUES('$type','$sharing','$rent','$facilities','$image')");

echo "Room Added";
?>