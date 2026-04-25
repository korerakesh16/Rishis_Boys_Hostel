<!-- 🌙 FOOTER -->
<footer class="footer mt-5 pt-5 pb-3">

<style>

/* FOOTER */
.footer {
    background: linear-gradient(90deg, #000000, #1c1c1c);
    color: #ccc;
    padding-top: 40px;
}

/* Titles */
.footer h5 {
    color: #ffc107;
    margin-bottom: 15px;
    font-size: 18px;
}

/* Text */
.footer p, .footer a {
    font-size: 14px;
    color: #ccc;
    line-height: 1.6;
    text-decoration: none;
}

/* Hover */
.footer a:hover {
    color: #ffc107;
    padding-left: 5px;
}

/* Social */
.footer .social-icons {
    margin-top: 10px;
}

.footer .social-icons i {
    font-size: 18px;
    margin-right: 12px;
    cursor: pointer;
    transition: 0.3s;
}

.footer .social-icons i:hover {
    color: #ffc107;
    transform: scale(1.2);
}

/* Bottom */
.footer-bottom {
    border-top: 1px solid #444;
    margin-top: 25px;
    padding-top: 10px;
    text-align: center;
    font-size: 13px;
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {

    .footer {
        text-align: center;
    }

    .footer .row > div {
        margin-bottom: 20px;
    }

    .footer h5 {
        font-size: 17px;
    }

    .footer p {
        font-size: 13px;
    }

    .social-icons {
        justify-content: center;
    }
}

</style>

<div class="container">
<div class="row">

<!-- About -->
<div class="col-md-4">
    <h5>🏠 Rishi's Boys Hostel</h5>
    <p>
        Comfortable and affordable accommodation for students and professionals.
        Safe, hygienic, and friendly environment with all facilities.
    </p>
</div>

<!-- Address -->
<div class="col-md-4">
    <h5>📍 Address</h5>
    <p>
        Near MCC Girls Hostel,<br>
        Opposite SV OYO,<br>
        Gandimaisamma, Medchal,<br>
        Hyderabad
    </p>
</div>

<!-- Contact -->
<div class="col-md-4">
    <h5>📞 Contact</h5>
    <p>Phone: <a href="tel:9032828920">9032828920</a></p>
    <p>Email: rishisboyshostel2026@gmail.com</p>

    <div class="social-icons">
        <i class="bi bi-facebook"></i>
        <i class="bi bi-instagram"></i>
        <i class="bi bi-whatsapp"></i>
    </div>
</div>

</div>

<!-- Bottom -->
<div class="footer-bottom">
    <p>© <?php echo date("Y"); ?> Rishi's Boys Hostel | All Rights Reserved</p>
</div>

</div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>