<?php
include 'config.php';

$query = mysqli_query($conn,"SELECT * FROM appointments");
?>

<!DOCTYPE html>
<html>
<head>

<title>Appointments</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>

body{
background:#061539;
color:white;
padding:40px;
}

</style>

</head>

<body>

<h1 class="mb-4">All Appointments</h1>

<table class="table table-dark table-bordered">

<tr>

<th>ID</th>

<th>Doctor</th>

<th>Date</th>

<th>Time</th>

<th>Status</th>

</tr>

<?php while($row=mysqli_fetch_assoc($query)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['doctor_name']; ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td><?php echo $row['appointment_time']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>