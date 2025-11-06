<?php
header('Content-Type: application/json');
include('dbconnect/connect.php');
$result = $conn->query("SELECT item_name, quantity, unit, expiry_date FROM inventory ORDER BY item_name ASC");
$inventory = [];
while ($row = $result->fetch_assoc()) {
    $inventory[] = $row;
}
echo json_encode($inventory);
$conn->close();
?>