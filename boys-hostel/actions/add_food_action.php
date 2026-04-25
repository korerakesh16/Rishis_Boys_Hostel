<?php
include("../includes/db.php");

$day=$_POST['day'];
$b=$_POST['breakfast'];
$l=$_POST['lunch'];
$d=$_POST['dinner'];

$conn->query("INSERT INTO food_menu(day,breakfast,lunch,dinner)
VALUES('$day','$b','$l','$d')");

echo "Food Added";
?>