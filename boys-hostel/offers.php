<?php include("includes/header.php"); ?>

<style>
body {
    background: #f8f9fa;
    font-family: 'Segoe UI', sans-serif;
}

/* Title */
h2 {
    font-weight: bold;
    color: #343a40;
    animation: fadeDown 0.8s ease;
}

/* Cards */
.card {
    border-radius: 15px;
    transition: 0.4s;
    background: #fff;
}

/* Hover */
.card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

/* Gradient Borders */
.card::before {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 15px;
    padding: 2px;
    background: linear-gradient(135deg, #0d6efd, #6610f2, #20c997);
    -webkit-mask:
        linear-gradient(#fff 0 0) content-box,
        linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
}

/* Card Body Fix */
.card {
    position: relative;
    overflow: hidden;
}

/* Animation */
.fade-up {
    animation: fadeUp 1s ease;
}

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
    h2 {
        font-size: 1.5rem;
    }
}
</style>

<div class="container mt-5 fade-up">
    <h2 class="text-center mb-4">🎁 Special Offers</h2>

    <div class="row text-center">

        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🎉 New Year Offer</h5>
                <p>Get 20% discount on first month rent</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>👨‍🎓 Student Offer</h5>
                <p>Special pricing for students with ID proof</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🏠 Group Offer</h5>
                <p>Book with friends and get extra discounts</p>
            </div>
        </div>

        <!-- NEW OFFERS -->

        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🔥 Early Booking Offer</h5>
                <p>Book in advance and get special rent benefits</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🎊 Festival Offer</h5>
                <p>Enjoy special meals and offers during festivals</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>💼 Working Professionals</h5>
                <p>Flexible rent plans for employees</p>
            </div>
        </div>

    </div>
</div>

<script>
document.querySelectorAll(".card").forEach((card, index) => {
    card.style.opacity = "0";
    card.style.transform = "translateY(30px)";
    setTimeout(() => {
        card.style.transition = "0.6s";
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
    }, index * 150);
});
</script>

<?php include("includes/footer.php"); ?>