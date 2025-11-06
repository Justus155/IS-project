<?php
header('Content-Type: application/json');
include('dbconnect/connect.php');
$result = $conn->query("SELECT item_name, quantity, description, next_stock, status FROM stock ORDER BY item_name ASC");
$stock = [];
while ($row = $result->fetch_assoc()) {
    $stock[] = $row;
}
echo json_encode($stock);
$conn->close();
?>
