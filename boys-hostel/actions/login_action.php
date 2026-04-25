<?php
session_start();
include("../includes/db.php");

$user=$_POST['username'];
$pass=$_POST['password'];

$res=$conn->query("SELECT * FROM admin WHERE username='$user' AND password='$pass'");

if($res->num_rows>0){
$_SESSION['rishi']="yes";
header("Location: ../admin/dashboard.php");
}else{
echo "Login Failed";
}
?>