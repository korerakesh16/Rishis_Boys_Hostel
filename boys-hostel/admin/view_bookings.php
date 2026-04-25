<?php
include("../includes/db.php");

$result = $conn->query("SELECT * FROM bookings");
?>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* Container */
.table-wrapper {
    max-width: 900px;
    margin: 60px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    animation: fadeUp 0.7s ease;
}

/* Title */
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

/* Header */
th {
    background: #007bff;
    color: white;
    padding: 12px;
    text-align: center;
}

/* Cells */
td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

/* Row Hover */
tr:hover {
    background: #f1f3ff;
}

/* Animation */
@keyframes fadeUp {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 768px) {
    .table-wrapper {
        width: 95%;
        padding: 15px;
    }

    table {
        font-size: 14px;
    }
}
</style>

<div class="table-wrapper">

<h2>📋 Bookings</h2>

<table border="1">
<tr>
<th>Name</th>
<th>Phone</th>
<th>Room ID</th>
<th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['room_id']; ?></td>
<td><?php echo $row['checkin']; ?></td>
</tr>
<?php } ?>

</table>

</div>