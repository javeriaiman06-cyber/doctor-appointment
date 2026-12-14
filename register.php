<?php

include 'config.php';

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO patients(fullname,email,password)
              VALUES('$fullname','$email','$password')";

    $result = mysqli_query($conn,$query);

    if($result){

        echo "<script>alert('Registration Successful');</script>";

    }else{

        echo "<script>alert('Registration Failed');</script>";
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    padding:0;
    font-family:'Poppins', sans-serif;
    background:
    linear-gradient(rgba(15,23,42,0.85), rgba(15,23,42,0.85)),
    url('https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?q=80&w=1470&auto=format&fit=crop');

    background-size:cover;
    background-position:center;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.register-box{

    width:400px;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    padding:40px;
    border-radius:25px;
    color:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
}

.register-box h2{
    text-align:center;
    margin-bottom:30px;
    font-weight:700;
}

.form-control{
    height:50px;
    border-radius:12px;
    margin-bottom:20px;
}

.btn-register{
    width:100%;
    height:50px;
    border:none;
    border-radius:12px;
    background:#38bdf8;
    color:white;
    font-size:18px;
    font-weight:600;
    transition:0.3s;
}

.btn-register:hover{
    background:white;
    color:#0f172a;
}

.login-link{
    text-align:center;
    margin-top:20px;
}

.login-link a{
    color:#38bdf8;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="register-box">

<h2>Create Account</h2>

<form method="POST">

<input type="text" name="fullname" class="form-control" placeholder="Full Name" required>

<input type="email" name="email" class="form-control" placeholder="Email Address" required>

<input type="password" name="password" class="form-control" placeholder="Password" required>

<button type="submit" name="register" class="btn-register">
Register
</button>

</form>

<div class="login-link">

Already have an account?

<a href="login.php">Login</a>

</div>

</div>

</body>
</html>