<?php
require_once 'getData.php';
use function getData\getDevice;
use function getData\getDevices;
use function getData\getLocations;
$devices = getDevices();
$locations = getLocations();



$serials = [];
$id = trim($_POST['id']);
$name = trim($_POST['name']);
$serial = trim($_POST['serial']);
$status = $_POST['status'];
$location = $_POST['location'];

$updatedInfos = [
    'id' => $id,
    'name' => $name,
    'serial' => $serial,
    'status' => $status,
    'location' => $location
];

$deviceInfos = getDevice($id);

foreach ($locations as $location) {
    if ($deviceInfos['location_name'] == $location['name']) {
        $deviceInfos['location'] = $location['id'];
    }
}

foreach ($devices as $device) {
    if ($device['id'] !== $id) {
        $serials[] = $device['serial'];
    }
}


$con = mysqli_connect('database', 'iot_user', 'iot_password', 'iot_platform');



session_start();

if (!preg_match('/^[\p{L}\p{N}][\p{L}\p{N} _-]{1,49}$/u', $name)) {
    $_SESSION['name'] = "Invalid device name" ?? null;
}

if (!preg_match('/^[a-zA-Z0-9_-]{3,50}$/', $serial) || in_array($serial, $serials)) {
    $_SESSION['serial'] = "Invalid serial number" ?? null;
}

if (!isset($_SESSION['serial']) && !isset($_SESSION['name'])) {
    foreach ($updatedInfos as $key => $upInfo) {
        $oldInfo = $deviceInfos[$key];
        if ($oldInfo != $upInfo) {
            if($key == 'location_name') {
                continue;
            }
            $name = mysqli_real_escape_string($con, $upInfo);
            $modifyQuery = "UPDATE Devices SET $key = '$upInfo' WHERE id = $id";
            mysqli_query($con, $modifyQuery);
        }
    }
}
$_SESSION['success'] = true;
header("Location: /pages/devices.php");
exit();
?>