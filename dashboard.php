<?php

session_start();
include '../config.php';

$email = $_SESSION['email'];

$query = "SELECT * FROM patients
WHERE email='$email'";

$result = mysqli_query($conn,$query);

$user = mysqli_fetch_assoc($result);

if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patient Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    color:white;
    font-family:Arial;
}

.dashboard{
    padding:50px;
}

.card{
    border:none;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="dashboard">

<h1>
Welcome,
<?php echo $user['fullname']; ?>
</h1>

<p>
<?php echo $user['email']; ?>
</p>
<a href="../logout.php" class="btn btn-danger mb-4">
Logout
</a>

<p>You are successfully logged in.</p>

<div class="row mt-5">

<div class="col-md-4">

<a href="../book_appointment.php" style="text-decoration:none;">

<div class="card p-4 bg-primary text-white">

<h3>Book Appointment</h3>

<p>Schedule your doctor appointment.</p>

</div>

</a>

</div>

<div class="col-md-4">

<a href="http://localhost/doctor_appointment/telemedicine.php" style="text-decoration:none;">

<div class="card p-4 bg-success text-white">

<h3>Video Consultation</h3>

<p>Start online doctor meeting.</p>

</div>

</a>

</div>

<div class="col-md-4">

<div class="card p-4 bg-dark text-white">

<h3>Medical History</h3>

<p>Check your records anytime.</p>

</div>

</div>

</div>

</div>
<div class="container mt-5">

<h2 class="text-white mb-4">
My Appointments
</h2>

<table class="table table-bordered table-light">

<tr>
<th>ID</th>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

include '../config.php';

$query = "SELECT * FROM appointments";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['doctor_name']; ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td><?php echo $row['appointment_time']; ?></td>

<td><?php

if($row['status'] == 'Pending'){
echo "<span style='color:orange;
font-weight:bold;'>Pending</span>";
}

elseif($row['status'] == 'Approved'){
echo "<span style='color:lightgreen;
font-weight:bold;'>Approved</span>";
}

else{
echo "<span style='color:red;
font-weight:bold;'>Cancelled</span>";
}

?></td>
<td>

<a href="cancel.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm">

Cancel

</a>

</td>
</tr>

<?php } ?>

</table>

</div>
</body>
</html>