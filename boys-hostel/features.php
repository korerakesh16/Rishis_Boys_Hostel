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
    position: relative;
    overflow: hidden;
}

/* Hover */
.card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

/* Gradient Border */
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

/* Animations */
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
    <h2 class="text-center mb-4">🌟 Our Features</h2>

    <div class="row text-center">

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>📶 Free WiFi</h5>
                <p>High-speed internet available for study, work and entertainment</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🍽️ Healthy Food</h5>
                <p>Nutritious, hygienic and freshly prepared meals daily</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🔐 Security</h5>
                <p>24/7 CCTV surveillance ensuring safety and protection</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>⚡ Power Backup</h5>
                <p>Uninterrupted electricity with full backup support</p>
            </div>
        </div>

        <!-- ADDITIONAL FEATURES -->

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🧹 Daily Cleaning</h5>
                <p>Rooms and bathrooms cleaned regularly for hygiene</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🚿 24/7 Hot Water</h5>
                <p>Geyser facility available anytime in all bathrooms</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🧺 Laundry Facility</h5>
                <p>Washing machines available for all residents</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>🎉 Festival Celebrations</h5>
                <p>Special meals and celebrations during regional festivals</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow h-100">
                <h5>😊 Friendly Environment</h5>
                <p>Comfortable and friendly atmosphere for all residents</p>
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
    }, index * 120);
});
</script>

<?php include("includes/footer.php"); ?>