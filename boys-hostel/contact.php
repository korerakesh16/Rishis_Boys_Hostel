<?php include("includes/header.php"); ?>

<style>
body {
    background: #f8f9fa;
    font-family: 'Segoe UI', sans-serif;
}

/* Container Card */
.contact-box {
    max-width: 500px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    animation: fadeUp 0.8s ease;
}

/* Title */
h2 {
    text-align: center;
    font-weight: bold;
    color: #343a40;
    margin-bottom: 20px;
}

/* Inputs */
.form-control {
    border-radius: 10px;
    padding: 10px;
    transition: 0.3s;
}

/* Input Focus */
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 8px rgba(13,110,253,0.3);
}

/* Button */
.btn-primary {
    width: 100%;
    border-radius: 25px;
    padding: 10px;
    transition: 0.3s;
}

/* Button Hover */
.btn-primary:hover {
    background: #ffc107;
    color: black;
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Animation */
@keyframes fadeUp {
    from {opacity:0; transform: translateY(40px);}
    to {opacity:1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 768px) {
    .contact-box {
        padding: 20px;
    }
}
</style>

<div class="container mt-5">
    <div class="contact-box">
        <h2>📞 Contact Us</h2>

        <form action="actions/save_enquiry.php" method="POST">
            <input type="text" name="name" class="form-control mb-3" placeholder="👤 Name" required>
            <input type="text" name="phone" class="form-control mb-3" placeholder="📱 Phone" required>
            <textarea name="message" class="form-control mb-3" rows="4" placeholder="✉️ Message"></textarea>
            <button class="btn btn-primary">🚀 Send Message</button>
        </form>
    </div>
</div>

<?php include("includes/footer.php"); ?>