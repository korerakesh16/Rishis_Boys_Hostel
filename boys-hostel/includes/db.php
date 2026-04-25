<?php
$conn = new mysqli("localhost","root","","pg_hostel");

if($conn->connect_error){
    die("Connection Failed");
}
?>