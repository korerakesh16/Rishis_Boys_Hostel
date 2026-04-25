<?php include("includes/header.php"); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family:'Plus Jakarta Sans',sans-serif;
    background:#f9fafc;
}

/* HERO */
.hero {
    background: linear-gradient(125deg,#111827,#1e293b,#2d1b4e);
    color:white;
    border-radius:28px;
    padding:60px 20px;
    text-align:center;
}

.hero h1 { font-size:clamp(1.8rem,5vw,3rem); font-weight:800; }
.hero .lead { font-size:clamp(1rem,2.5vw,1.2rem); }

/* BUTTON */
.hero .btn { margin:8px; border-radius:50px; }

/* TITLE */
.section-title {
    text-align:center;
    font-weight:800;
    font-size:clamp(1.5rem,4vw,2.3rem);
    margin-bottom:40px;
}

/* CARDS */
.card-custom {
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 10px 20px rgba(0,0,0,0.08);
}

/* FEATURE ICON */
.feature-icon { font-size:2rem; margin-bottom:10px; }

/* CTA */
.cta {
    background:linear-gradient(125deg,#0f172a,#2e1065);
    color:white;
    border-radius:30px;
    padding:50px 20px;
    text-align:center;
}

.pulse-number {
    font-size:clamp(1.3rem,5vw,1.8rem);
    font-weight:bold;
    margin:10px 0;
}

/* MOBILE */
@media(max-width:576px){
    .hero .btn { display:block; width:100%; }
}
</style>

<!-- HERO -->
<div class="container mt-5">
    <div class="hero">
        <h1>🏠 Welcome to Rishi's Boys Hostel</h1>
        <p class="lead mt-3">Safe | Affordable | Comfortable Living</p>

        <div class="mt-4">
            <a href="rooms.php" class="btn btn-light">📋 View Rooms</a>
            <a href="contact.php" class="btn btn-warning">📞 Contact Us</a>
        </div>
    </div>
</div>

<!-- OFFERS -->
<div class="container mt-5">
    <h2 class="section-title">🎉 Exclusive Offers</h2>

    <div class="card card-custom text-center">
        <p>🔥 Special discounts on monthly rent</p>
        <p>👨‍🎓 Special student offers available</p>
        <p>👥 Group booking discounts</p>
        <p>🎊 Festival special benefits</p>

        <hr>

        <p><strong>📞 Contact Santhosh: 90328 28920</strong></p>
    </div>
</div>

<!-- ROOMS -->
<div class="container mt-5">
    <h2 class="section-title">🛏️ Our Room Options</h2>

    <div class="row g-4">

        <div class="col-md-6 col-lg-3">
            <div class="card card-custom text-center">
                <h5>👤 Single Sharing</h5>
                <p>
                ✔ Private room<br>
                ✔ Peaceful environment<br>
                ✔ Best for working professionals<br>
                ✔ Personal space & privacy
                </p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-custom text-center">
                <h5>👥 Triple Sharing</h5>
                <p>
                ✔ Budget friendly<br>
                ✔ Comfortable beds<br>
                ✔ Ideal for students<br>
                ✔ Friendly roommates
                </p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-custom text-center">
                <h5>👨‍👨‍👦 Four Sharing</h5>
                <p>
                ✔ Affordable living<br>
                ✔ Spacious rooms<br>
                ✔ Social environment<br>
                ✔ Good ventilation
                </p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card card-custom text-center">
                <h5>👨‍👨‍👨‍👦 Five Sharing</h5>
                <p>
                ✔ Lowest cost option<br>
                ✔ Perfect for groups<br>
                ✔ Community living<br>
                ✔ Budget friendly stay
                </p>
            </div>
        </div>

    </div>
</div>

<!-- FEATURES -->
<div class="container mt-5">
    <h2 class="section-title">🌟 Our Features</h2>

    <div class="row g-4">

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">🍽️</div>
                <h5>Healthy Food</h5>
                <p>Fresh, hygienic and nutritious meals prepared daily for residents.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">📶</div>
                <h5>High-Speed WiFi</h5>
                <p>Unlimited fast internet for studies, work, and entertainment.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">🧹</div>
                <h5>Daily Cleaning</h5>
                <p>Regular cleaning ensures hygiene and a comfortable stay.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">🚿</div>
                <h5>24/7 Hot Water</h5>
                <p>Hot water available anytime for your convenience.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">🔐</div>
                <h5>Security</h5>
                <p>24/7 CCTV surveillance and secure environment.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">🎉</div>
                <h5>Festival Celebrations</h5>
                <p>Special food and celebrations during festivals.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">🧺</div>
                <h5>Laundry Facility</h5>
                <p>Washing machines available for residents.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card card-custom text-center">
                <div class="feature-icon">😊</div>
                <h5>Friendly Environment</h5>
                <p>Peaceful, safe, and comfortable atmosphere.</p>
            </div>
        </div>

    </div>
</div>

<!-- CTA -->
<div class="container mt-5 mb-5">
    <div class="cta">
        <h3>📞 Need More Information?</h3>
        <p>Contact us for booking, offers, and availability</p>

        <div class="pulse-number">📱 90328 28920</div>

        <p>📍 Near MCC Girls Hostel, Opposite SV OYO, Gandimaisamma, Medchal, Hyderabad</p>

        <a href="contact.php" class="btn btn-light mt-3">💬 Reach Us</a>
    </div>
</div>

<?php include("includes/footer.php"); ?>