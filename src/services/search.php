<?php
namespace search;

use function getData\connectDatabase;

require_once __DIR__ . "/getData.php";
function searchDevices()
{

    $name = trim($_GET["name"] ?? "");
    $filter = trim($_GET["filter"] ?? "");

    $con = connectDatabase();

    $sql = "
    SELECT
    d.id,
    d.name,
    d.serial,
    d.status,
    l.name AS location_name
    FROM Devices AS d
    INNER JOIN Locations AS l ON d.location = l.id
    WHERE d.name LIKE ?
    ";

    if ($filter !== "") {
        $sql .= " AND d.status = ?";
    }

    $sql .= " ORDER BY d.name";

    $stmt = mysqli_prepare($con, $sql);

    $search_name = "$name";

    if ($filter !== "") {
        mysqli_stmt_bind_param($stmt, "ss", $search_name, $filter);
    } else {
        mysqli_stmt_bind_param($stmt, "s", $search_name);
    }

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $devices = mysqli_fetch_all($result, MYSQLI_ASSOC);


    return $devices;
}

?>