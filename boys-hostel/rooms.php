<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
body {
    background: #f8f9fa;
    color: #333;
}

.page-title {
    color: #333;
    font-weight: bold;
}

.card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    background: #ffffff;
    transition: 0.4s;
}

.card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.card-img-top {
    transition: 0.5s;
}

.card:hover .card-img-top {
    transform: scale(1.08);
}

.card-body {
    color: #333;
}

.price {
    color: #28a745;
    font-weight: bold;
    font-size: 18px;
}

.btn-primary {
    border-radius: 25px;
    transition: 0.3s;
}

.btn-primary:hover {
    background: #ffc107;
    color: black;
    transform: scale(1.08);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.fade-up {
    animation: fadeUp 1s ease;
}

@keyframes fadeUp {
    from {opacity:0; transform:translateY(40px);}
    to {opacity:1; transform:translateY(0);}
}
</style>

<div class="container mt-5 fade-up">
    <h2 class="text-center mb-4 page-title">🏠 Available Rooms</h2>
    <div class="row">

<?php
$result = $conn->query("SELECT * FROM rooms");
while($row = $result->fetch_assoc()){
?>

    <div class="col-md-4" data-aos="fade-up">
        <div class="card mb-4 shadow-sm">

            <img src="assets/images/<?php echo $row['image']; ?>" 
                 class="card-img-top" 
                 style="height:200px; object-fit:cover;">

            <div class="card-body text-center">
                <h5>🛏️ <?php echo $row['room_type']; ?></h5>

                <p><strong>👥 <?php echo $row['sharing_type']; ?> Sharing</strong></p>

                <p class="price">₹<?php echo $row['rent']; ?>/month</p>

                <p><?php echo $row['facilities']; ?></p>

                <a href="booking.php?room_id=<?php echo $row['id']; ?>" 
                   class="btn btn-primary w-100">
                   🚀 Book Now
                </a>
            </div>

        </div>
    </div>

<?php } ?>

    </div>
</div>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 800,
    once: true
});
</script>

<?php include("includes/footer.php"); ?>