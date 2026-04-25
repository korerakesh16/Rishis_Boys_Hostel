<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<style>
body {
    background: #f8f9fa;
    font-family: 'Segoe UI', sans-serif;
}

.booking-box {
    max-width: 500px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    animation: fadeUp 0.8s ease;
}

h2 {
    text-align: center;
    font-weight: bold;
    color: #343a40;
    margin-bottom: 20px;
}

.form-control {
    border-radius: 10px;
    padding: 10px;
    transition: 0.3s;
}

.form-control:focus {
    border-color: #198754;
    box-shadow: 0 0 8px rgba(25,135,84,0.3);
}

.btn-success {
    width: 100%;
    border-radius: 25px;
    padding: 10px;
    transition: 0.3s;
}

.btn-success:hover {
    background: #ffc107;
    color: black;
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

@keyframes fadeUp {
    from {opacity:0; transform: translateY(40px);}
    to {opacity:1; transform: translateY(0);}
}

@media (max-width: 768px) {
    .booking-box {
        padding: 20px;
    }
}
</style>

<div class="container mt-5">
    <div class="booking-box">
        <h2>🛏️ Book Room</h2>

        <form action="actions/save_booking.php" method="POST">
        
            <input type="hidden" name="room_id" value="<?php echo $_GET['room_id']; ?>">

            <input type="text" name="name" class="form-control mb-3" placeholder="👤 Your Name" required>

            <input type="text" name="phone" class="form-control mb-3" placeholder="📱 Phone Number" required>

            <input type="date" name="checkin" class="form-control mb-3" required>

            <button class="btn btn-success">🚀 Confirm Booking</button>

        </form>
    </div>
</div>

<?php include("includes/footer.php"); ?>