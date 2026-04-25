<?php
include("../includes/db.php");

$name=$_POST['name'];
$phone=$_POST['phone'];
$message=$_POST['message'];

$conn->query("INSERT INTO enquiries(name,phone,message)
VALUES('$name','$phone','$message')");

echo "Submitted Successfully";
?>