<?php

include '../config.php';

$id = $_GET['id'];

$query = "DELETE FROM appointments
WHERE id='$id'";

mysqli_query($conn,$query);

header("Location: dashboard.php");

?>