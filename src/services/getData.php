<?php
namespace getData;

function connectDatabase()
{
    $con = mysqli_connect('database', 'iot_user', 'iot_password', 'iot_platform');
    if (mysqli_connect_errno()) {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }

    return $con;
}
function getDevices()
{
    $con = connectDatabase();

    $devices_query = "SELECT d.id, d.name, d.serial, d.status, l.name AS location_name FROM Devices AS d INNER JOIN Locations AS l ON d.location = l.id ORDER BY d.name";

    $devices_response = mysqli_query($con, $devices_query);
    $devices = mysqli_fetch_all($devices_response, MYSQLI_ASSOC);

    return $devices;
}

function getDevice($device_id)
{
    $con = connectDatabase();

    $device_query = "SELECT d.id, d.name, d.serial, d.status, l.name AS location_name FROM Devices AS d INNER JOIN Locations AS l ON d.location = l.id WHERE d.id = $device_id";
    $device_stmt = mysqli_query($con, $device_query);
    $device = mysqli_fetch_assoc($device_stmt);

    return $device;

}

function getLocations()
{
    $con = connectDatabase();

    $locations_query = "SELECT id, name FROM Locations GROUP BY name, id ORDER BY name";
    $locations_response = mysqli_query($con, $locations_query);
    $locations = mysqli_fetch_all($locations_response, MYSQLI_ASSOC);

    return $locations;
}

function getTemperature()
{
    $con = connectDatabase();

    $avg_temp_query = "SELECT
        ROUND(AVG(m.value), 1) AS average_temperature
    FROM Measures AS m INNER JOIN Sensors AS s ON m.sensor = s.id
    where s.type = 'Temperature'";
    $avg_temp_stmt = mysqli_query($con, $avg_temp_query);
    $avg_temp_result = mysqli_fetch_assoc($avg_temp_stmt);

    $lowest_temp_query = "SELECT
        ROUND(MIN(m.value), 1) AS lowest_temperature
    FROM Measures AS m INNER JOIN Sensors AS s ON m.sensor = s.id
    WHERE s.type = 'Temperature'"; 
    $lowest_temp_stmt = mysqli_query($con, $lowest_temp_query);
    $lowest_temp_result = mysqli_fetch_assoc($lowest_temp_stmt);

    $highest_temp_query = "SELECT
        ROUND(MAX(m.value), 1) AS highest_temperature
    FROM Measures AS m INNER JOIN Sensors AS s ON m.sensor = s.id
    WHERE s.type = 'Temperature'";
    $highest_temp_stmt = mysqli_query($con, $highest_temp_query);
    $highest_temp_result = mysqli_fetch_assoc($highest_temp_stmt);

    return [$avg_temp_result["average_temperature"], $lowest_temp_result["lowest_temperature"], $highest_temp_result["highest_temperature"]];
}

?>