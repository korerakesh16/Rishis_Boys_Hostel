<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<style>

/* ===== BODY ===== */
body {
    margin: 0;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    overflow-x: hidden;
}

/* ===== BACKGROUND GLOW ===== */
body::before,
body::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.15;
    z-index: 0;
}

body::before {
    width: 350px;
    height: 350px;
    background: #0d6efd;
    top: 10%;
    left: 10%;
}

body::after {
    width: 300px;
    height: 300px;
    background: #ffc107;
    bottom: 10%;
    right: 10%;
}

/* ===== WRAPPER ===== */
.login-wrapper {
    width: 100%;
    max-width: 400px;
    position: relative;
    z-index: 2;
}

/* ===== FORM CARD ===== */
form {
    width: 100%;
    padding: 35px;
    border-radius: 20px;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(8px);
    box-shadow: 0 20px 45px rgba(0,0,0,0.12);
    text-align: center;
    animation: fadeUp 0.8s ease;
}

/* Hover (desktop only) */
@media (hover:hover) {
    form:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.18);
    }
}

/* ===== TITLE ===== */
.admin-title {
    font-size: clamp(20px, 4vw, 26px);
    font-weight: 700;
    color: #343a40;
    margin-bottom: 25px;
}

/* ===== INPUTS ===== */
form input {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 15px;
    border-radius: 12px;
    border: 1px solid #ddd;
    font-size: 14px;
    transition: 0.3s;
}

form input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 8px rgba(13,110,253,0.25);
    outline: none;
}

/* ===== BUTTON ===== */
form button {
    width: 100%;
    padding: 12px;
    border-radius: 30px;
    border: none;
    background: linear-gradient(45deg, #0d6efd, #6610f2);
    color: white;
    font-weight: 600;
    font-size: 15px;
    transition: 0.3s;
}

@media (hover:hover) {
    form button:hover {
        transform: scale(1.04);
        box-shadow: 0 8px 20px rgba(13,110,253,0.4);
    }
}

form button:active {
    transform: scale(0.97);
}

/* ===== ANIMATION ===== */
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== MOBILE ===== */
@media (max-width: 576px) {

    body {
        align-items: flex-start;
        padding-top: 60px;
    }

    form {
        padding: 25px;
        border-radius: 16px;
    }

    .admin-title {
        font-size: 20px;
    }

    form input {
        padding: 11px;
    }

    form button {
        padding: 11px;
    }
}

</style>

</head>

<body>

<div class="login-wrapper">

    <form action="../actions/login_action.php" method="POST">

        <div class="admin-title">🔐 Admin Login</div>

        <input type="text" name="username" placeholder="👤 Username" required>
        <input type="password" name="password" placeholder="🔑 Password" required>

        <button type="submit">🚀 Login</button>

    </form>

</div>

</body>
</html>