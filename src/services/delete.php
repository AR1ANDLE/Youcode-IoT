<?php 
    $id = $_GET['id'];
    $con = mysqli_connect('database', 'iot_user', 'iot_password', 'iot_platform');
    
    $deleteQuery = "DELETE FROM Devices WHERE id = $id";
    mysqli_query($con, $deleteQuery);
    header("Location: /pages/devices.php");
?>