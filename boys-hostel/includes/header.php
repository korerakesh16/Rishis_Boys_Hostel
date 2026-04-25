<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Rishi's Boys Hostel</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* 🌌 Navbar */
.navbar {
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(12px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    padding: 10px 0;
}

/* Logo */
.navbar-brand {
    font-size: clamp(18px, 3vw, 24px);
    font-weight: bold;
    color: #fff !important;
}

/* Links */
.nav-link-custom {
    color: #ddd;
    font-size: 15px;
    margin-right: 18px;
    position: relative;
    transition: 0.3s;
}

/* Hover */
.nav-link-custom:hover {
    color: #ffc107;
}

/* Underline */
.nav-link-custom::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: -4px;
    left: 0;
    background: #ffc107;
    transition: 0.3s;
}

.nav-link-custom:hover::after {
    width: 100%;
}

/* Admin Button */
.admin-btn {
    border-radius: 20px;
    padding: 6px 14px;
}

/* ===== MOBILE ===== */
@media (max-width: 992px) {

    .navbar-collapse {
        background: rgba(0,0,0,0.95);
        padding: 15px;
        border-radius: 10px;
        margin-top: 10px;
    }

    .nav-link-custom {
        display: block;
        margin: 10px 0;
        font-size: 16px;
    }

    .admin-btn {
        width: 100%;
        margin-top: 10px;
    }
}

</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand" href="index.php">
    🏠 Rishi's Boys Hostel
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse justify-content-end" id="navbarNav">

<a href="index.php" class="nav-link-custom">Home</a>
<a href="rooms.php" class="nav-link-custom">Rooms</a>
<a href="food.php" class="nav-link-custom">Food</a>
<a href="offers.php" class="nav-link-custom">Offers</a>
<a href="features.php" class="nav-link-custom">Features</a>
<a href="contact.php" class="nav-link-custom">Contact</a>

<a href="admin/login.php" class="btn btn-outline-warning btn-sm admin-btn ms-2">
    <i class="bi bi-person-lock"></i> Admin
</a>

</div>
</div>
</nav>