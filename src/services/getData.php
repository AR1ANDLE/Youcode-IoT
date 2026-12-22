<?php namespace getData;
function getDevices() {

    $con = mysqli_connect('database', 'iot_user', 'iot_password', 'iot_platform');

    if (mysqli_connect_errno()) {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }

    $devices_query = "SELECT d.name, d.serial, d.status, l.name AS location_name FROM Devices AS d INNER JOIN Locations AS l ON d.location = l.id ORDER BY d.name";

    $devices_response = mysqli_query($con, $devices_query);
    $devices = mysqli_fetch_all($devices_response, MYSQLI_ASSOC);

    return $devices;
}
?>