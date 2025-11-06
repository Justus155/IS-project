<?php
// recent_drivers_api.php: Returns all unique drivers (license_number, name) from the driver table
include_once('dbconnect/connect.php');
header('Content-Type: application/json');
$sql = "SELECT DISTINCT name, license_number FROM driver ORDER BY name ASC, license_number ASC";
$res = $conn->query($sql);
$drivers = [];
while ($row = $res->fetch_assoc()) {
    $drivers[] = $row;
}
echo json_encode($drivers);
$conn->close();
?>
