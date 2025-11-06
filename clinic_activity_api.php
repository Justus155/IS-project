<?php
// clinic_activity_api.php: Returns recent login activities for the current clinic
session_start();
include('dbconnect/connect.php');
header('Content-Type: application/json');
if (!isset($_SESSION['license_number'])) {
    echo json_encode([]);
    exit();
}
$license = $_SESSION['license_number'];
$sql = "SELECT activity, ip_address, timestamp FROM clinic_activity_log WHERE license_number = ? ORDER BY timestamp DESC LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $license);
$stmt->execute();
$result = $stmt->get_result();
$activities = [];
while ($row = $result->fetch_assoc()) {
    $activities[] = $row;
}
echo json_encode($activities);
$conn->close();
?>
