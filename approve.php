<?php


include("../config.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $query = "UPDATE appointments SET status='Approved' WHERE id='$id'";

    if(mysqli_query($conn, $query))
    {
        header("Location: dashboard.php");
        exit();
        
    }
    else
    {
        die("Database Error: " . mysqli_error($conn));
    }
}
else
{
    echo "No ID Received";
}

?>