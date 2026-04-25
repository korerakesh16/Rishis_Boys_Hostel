<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<style>
body {
    background: #f8f9fa;
    font-family: 'Segoe UI', sans-serif;
}

/* Title */
h2 {
    text-align: center;
    font-weight: bold;
    color: #343a40;
    margin-bottom: 30px;
    animation: fadeDown 0.8s ease;
}

/* Table */
.table {
    border-radius: 15px;
    overflow: hidden;
    background: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Header */
.table th {
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    color: white;
    text-align: center;
    font-weight: 600;
}

/* Cells */
.table td {
    text-align: center;
    vertical-align: middle;
    transition: 0.3s;
}

/* Row hover */
.table tbody tr:hover {
    background-color: #f1f3ff;
    transform: scale(1.01);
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

/* Mobile responsive */
@media (max-width: 768px) {

    h2 {
        font-size: 1.5rem;
    }

    .table {
        font-size: 14px;
    }

    .container {
        padding: 10px;
    }
}
</style>

<div class="container mt-5 fade-up">
<h2>🍽️ Food Menu</h2>

<table class="table table-bordered table-hover">
<tr>
<th>Day</th>
<th>Breakfast</th>
<th>Lunch</th>
<th>Dinner</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM food_menu");
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['day']; ?></td>
<td><?php echo $row['breakfast']; ?></td>
<td><?php echo $row['lunch']; ?></td>
<td><?php echo $row['dinner']; ?></td>
</tr>

<?php } ?>

</table>
</div>

<script>
document.querySelectorAll("tbody tr").forEach((row, index) => {
    row.style.opacity = "0";
    row.style.transform = "translateY(20px)";
    setTimeout(() => {
        row.style.transition = "0.5s";
        row.style.opacity = "1";
        row.style.transform = "translateY(0)";
    }, index * 100);
});
</script>

<?php include("includes/footer.php"); ?>