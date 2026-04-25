<?php
session_start();
if(!isset($_SESSION['admin'])){
header("Location: login.php");
}
?>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
}

/* Header */
.header {
    background-color: #343a40;
    color: white;
    padding: 15px 30px;
    font-size: 20px;
    animation: fadeDown 0.6s ease;
}

/* Container */
.container-box {
    max-width: 700px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    animation: fadeUp 0.8s ease;
}

/* Title */
.container-box h2 {
    margin-bottom: 25px;
    color: #333;
}

/* Buttons */
.container-box a {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 14px;
    margin-bottom: 15px;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    color: white;
    font-size: 16px;
    transition: 0.3s;
}

/* Colors */
.btn-primary { background-color: #007bff; }
.btn-success { background-color: #28a745; }
.btn-info { background-color: #17a2b8; }
.btn-warning { background-color: #ffc107; color: black; }

/* Hover */
.container-box a:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Animations */
@keyframes fadeUp {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
}

@keyframes fadeDown {
    from {opacity:0; transform: translateY(-30px);}
    to {opacity:1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 768px) {
    .container-box {
        width: 90%;
        padding: 20px;
    }
}
</style>

<div class="header">
    ⚙️ Admin Dashboard
</div>

<div class="container-box">

<h2>Welcome, Admin</h2>

<a href="add_room.php" class="btn-primary">🏠 Add Room</a>

<a href="add_food.php" class="btn-success">🍽️ Add Food Menu</a>

<a href="view_bookings.php" class="btn-info">📋 View Bookings</a>

<a href="view_enquiries.php" class="btn-warning">📞 View Contacts</a>

</div>