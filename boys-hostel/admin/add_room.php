<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* Wrapper */
.form-wrapper {
    max-width: 500px;
    margin: 60px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    animation: fadeUp 0.7s ease;
}

/* Title */
.form-title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
    color: #333;
}

/* Inputs */
form input,
form select,
form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    transition: 0.3s;
}

/* Focus */
form input:focus,
form select:focus,
form textarea:focus {
    border-color: #007bff;
    box-shadow: 0 0 6px rgba(0,123,255,0.3);
    outline: none;
}

/* Button */
form button {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: none;
    background: #007bff;
    color: white;
    font-weight: 600;
    transition: 0.3s;
}

/* Hover */
form button:hover {
    background: #0056b3;
    transform: translateY(-2px);
}

/* Animation */
@keyframes fadeUp {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 768px) {
    .form-wrapper {
        width: 90%;
        padding: 20px;
    }
}
</style>

<div class="form-wrapper">

<div class="form-title">🏠 Add Room</div>

<form action="../actions/add_room_action.php" method="POST" enctype="multipart/form-data">

<input type="text" name="room_type" placeholder="Room Type"><br>

<select name="sharing_type">
<option value="1">1 Sharing</option>
<option value="2">2 Sharing</option>
<option value="3">3 Sharing</option>
<option value="4">4 Sharing</option>
<option value="5">5 Sharing</option>
</select><br>

<input type="number" name="rent" placeholder="Rent"><br>

<textarea name="facilities" placeholder="Facilities"></textarea><br>

<input type="file" name="image"><br>

<button>Add Room</button>
</form>

</div>s