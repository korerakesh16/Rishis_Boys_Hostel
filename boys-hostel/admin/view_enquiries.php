<?php
include("../includes/db.php");

$result = $conn->query("SELECT * FROM enquiries");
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
    background: #28a745;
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

/* Message column */
td:last-child {
    text-align: left;
}

/* Row hover */
tr:hover {
    background: #f1fff5;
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

<h2>📞 Contact Enquiries</h2>

<table border="1" class="table">
<tr>
<th>Name</th>
<th>Phone</th>
<th>Message</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['message']; ?></td>
</tr>
<?php } ?>

</table>

</div>