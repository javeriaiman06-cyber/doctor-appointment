<?php

include 'config.php';

if(isset($_POST['create'])){

$patient = $_POST['patient'];

$doctor = $_POST['doctor'];

$link = $_POST['link'];

$date = $_POST['date'];

$query = "INSERT INTO telemedicine
(patient_name,doctor_name,meeting_link,meeting_date)

VALUES('$patient','$doctor','$link','$date')";

mysqli_query($conn,$query);

echo "<script>alert('Meeting Added');</script>";

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Telemedicine</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#0f172a;
color:white;
font-family:Arial;
}

.container{
margin-top:80px;
}

.box{
background:#1e293b;
padding:40px;
border-radius:20px;
}

.form-control{
margin-bottom:20px;
height:50px;
}

.btn{
width:100%;
height:50px;
background:#38bdf8;
border:none;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="box">

<h2 class="mb-4">Create Online Meeting</h2>

<form method="POST">

<input type="text"
name="patient"
class="form-control"
placeholder="Patient Name"
required>

<input type="text"
name="doctor"
class="form-control"
placeholder="Doctor Name"
required>

<input type="text"
name="link"
class="form-control"
placeholder="Google Meet Link"
required>

<input type="date"
name="date"
class="form-control"
required>

<button type="submit"
name="create"
class="btn btn-primary">

Create Meeting

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>