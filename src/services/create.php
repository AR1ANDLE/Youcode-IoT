<?php 
    require_once 'getData.php';
    use function getData\getDevices;
    $devices = getDevices();

    $serials = [];
    foreach ($devices as $device) {
        $serials[] = $device['serial'];
    }


    $con = mysqli_connect('database', 'iot_user', 'iot_password', 'iot_platform');
    
    $name = trim($_POST['name']);
    $serial = trim($_POST['serial']);
    $status = $_POST['status'];
    $location = $_POST['location'];

    session_start();
    
    if (!preg_match('/^[\p{L}\p{N}][\p{L}\p{N} _-]{1,49}$/u', $name)) {
        $_SESSION['name'] = "Invalid device name" ?? null;
    }
        
    if (!preg_match('/^[a-zA-Z0-9_-]{3,50}$/', $serial) || in_array($serial, $serials)) {
        $_SESSION['serial'] = "Invalid serial number" ?? null;
    }
    
    if (!isset($_SESSION['serial']) && !isset($_SESSION['name']))
        {
            $name = mysqli_real_escape_string($con, $_POST['name']);
            $serial = mysqli_real_escape_string($con, $_POST['serial']);
            $status = mysqli_real_escape_string($con, $_POST['status']);
            $location = mysqli_real_escape_string($con, $_POST['location']);
            
            $insertQuery = "INSERT INTO Devices (name, serial, status, location) VALUES ('$name', '$serial', '$status', '$location')";
            mysqli_query($con, $insertQuery);
        }
    $_SESSION['success'] = true;
    header("Location: /pages/devices.php");
    exit();

?>