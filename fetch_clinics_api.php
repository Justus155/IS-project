<?php
// fetch_clinics_api.php: Returns all clinics (name, license_number)
include_once('dbconnect/connect.php');
header('Content-Type: application/json');
$sql = "SELECT name, license_number FROM clinics ORDER BY name ASC";
$res = $conn->query($sql);
$clinics = [];
while ($row = $res->fetch_assoc()) {
    $clinics[] = $row;
}
echo json_encode($clinics);
$conn->close();
?>
