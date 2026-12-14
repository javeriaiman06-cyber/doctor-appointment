<?php

session_start();

include '../config.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM doctors
              WHERE email='$email'
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['doctor'] = $email;

        header("Location: dashboard.php");

    }else{

        echo "<script>alert('Invalid Login');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Doctor Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family:Arial;
}

.login-box{

    width:400px;
    background:#1e293b;

    padding:40px;

    border-radius:20px;

    color:white;

    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.form-control{

    margin-bottom:20px;
    height:50px;
}

.btn-login{

    width:100%;
    height:50px;

    border:none;

    background:#38bdf8;

    color:white;

    border-radius:10px;
}

</style>

</head>

<body>

<div class="login-box">

<h2 class="text-center mb-4">Doctor Login</h2>

<form method="POST">

<input type="email"
name="email"
class="form-control"
placeholder="Doctor Email"
required>

<input type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<button type="submit"
name="login"
class="btn-login">

Login

</button>

</form>

</div>

</body>
</html>