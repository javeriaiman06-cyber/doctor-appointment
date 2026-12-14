<?php

include 'config.php';
if(isset($_POST['submitRating'])){

$rating = $_POST['rating'];

$query = "INSERT INTO ratings(rating)
VALUES('$rating')";

mysqli_query($conn,$query);

}

$query = "SELECT * FROM doctors";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Doctors</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
background:#0f172a;
font-family:'Poppins', sans-serif;
color:white;
}

.container{
margin-top:60px;
}

.card{
background:#1e293b;
border:none;
border-radius:20px;
padding:20px;
text-align:center;
color:white;
transition:0.3s;
}

.card:hover{
transform:translateY(-10px);
}

.doctor-img{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
margin:auto;
margin-bottom:20px;
border:4px solid #38bdf8;
}

.btn-book{
background:#38bdf8;
border:none;
border-radius:10px;
padding:10px 20px;
color:white;
text-decoration:none;
}

.search-box{
margin-bottom:40px;
}

</style>

</head>

<body>

<div class="container">

<h1 class="text-center mb-5">Our Doctors</h1>
<div class="row justify-content-center mb-5">

<div class="col-md-6">

<input type="text"
id="searchDoctor"
class="form-control p-3"
placeholder="Search Doctor or Specialization">

</div>

</div>
<div class="row">

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<div class="col-md-4 mb-4">

<div class="card">

<?php

$image = "doctor1.jpg";

if($row['doctorname'] == "Dr. Sara"){
    $image = "doctor2.jpg";
}

if($row['doctorname'] == "Dr. Ali"){
    $image = "doctor3.jpg";
}

?>

<img src="images/doctors/<?php echo $image; ?>"
class="doctor-img">

<h3><?php echo $row['doctorname']; ?></h3>

<p><?php echo $row['specialization']; ?></p>
<p style="color:#38bdf8; font-weight:bold;">
Mon - Fri : 9AM - 2PM
<p style="color:lightgreen;
font-weight:bold;">

Consultation Fee: Rs. 2000

</p>
</p>
<form method="POST">

<select name="rating"
class="form-control mb-3">

<option>⭐ Rate Doctor</option>

<option value="1">⭐ 1</option>

<option value="2">⭐⭐ 2</option>

<option value="3">⭐⭐⭐ 3</option>

<option value="4">⭐⭐⭐⭐ 4</option>

<option value="5">⭐⭐⭐⭐⭐ 5</option>

</select>

<button type="submit"
name="submitRating"
class="btn btn-warning mb-3">

Submit Rating

</button>

</form>
<a href="book_appointment.php"
class="btn-book">

Book Appointment

</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
<script>

const search = document.getElementById('searchDoctor');

search.addEventListener('keyup', function(){

let filter = search.value.toLowerCase();

let cards = document.querySelectorAll('.card');

cards.forEach(card => {

let text = card.innerText.toLowerCase();

if(text.includes(filter)){

card.parentElement.style.display = '';

}else{

card.parentElement.style.display = 'none';

}

});

});

</script>

</body>
</html>
</html>