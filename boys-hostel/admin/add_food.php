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
form select,
form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    transition: 0.3s;
}

/* Focus */
form select:focus,
form input:focus {
    border-color: #28a745;
    box-shadow: 0 0 6px rgba(40,167,69,0.3);
    outline: none;
}

/* Button */
form button {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: none;
    background: #28a745;
    color: white;
    font-weight: 600;
    transition: 0.3s;
}

/* Hover */
form button:hover {
    background: #1e7e34;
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

<div class="form-title">🍽️ Add Food Menu</div>

<form action="../actions/add_food_action.php" method="POST">

<select name="day">
<option>Sunday</option>
<option>Monday</option>
<option>Tuesday</option>
<option>Wednesday</option>
<option>Thursday</option>
<option>Friday</option>
<option>Saturday</option>
</select><br>

<input type="text" name="breakfast" placeholder="Breakfast"><br>
<input type="text" name="lunch" placeholder="Lunch"><br>
<input type="text" name="dinner" placeholder="Dinner"><br>

<button>Add Menu</button>
</form>

</div>