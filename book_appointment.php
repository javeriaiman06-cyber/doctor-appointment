<?php

include 'config.php';

if(isset($_POST['book'])){

    $patient = $_POST['patient'];
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $query = "INSERT INTO appointments
    (patient_name,doctor_name,appointment_date,appointment_time,status)

    VALUES('$patient','$doctor','$date','$time','Pending')";

    $result = mysqli_query($conn,$query);

    if($result){

echo "

<div style='
background:#16a34a;
color:white;
padding:15px;
border-radius:10px;
text-align:center;
margin-bottom:20px;
font-weight:bold;
'>

Appointment Booked Successfully 🎉

</div>

";

    }else{

        echo "<script>alert('Failed');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    font-family:Arial;
    color:white;
}

.container{
    margin-top:80px;
}

.form-box{

    background:#1e293b;
    padding:40px;
    border-radius:20px;
}

.form-control{
    height:50px;
    margin-bottom:20px;
}

.btn-book{
    background:#38bdf8;
    border:none;
    height:50px;
    width:100%;
    color:white;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="form-box">

<h2 class="mb-4">Book Appointment</h2>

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

<input type="date"
name="date"
class="form-control"
required>

<input type="time"
name="time"
class="form-control"
required>

<button type="submit"
name="book"
class="btn-book">

Book Appointment

</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>