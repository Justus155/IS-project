<?php
header('Content-Type: application/json');
include_once('dbconnect/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle order creation with driver assignment (distributor orders)
    $clinic_license = isset($_POST['clinic_license']) ? trim($_POST['clinic_license']) : '';
    $item_name = isset($_POST['item_name']) ? trim($_POST['item_name']) : '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    $priority = isset($_POST['priority']) ? trim($_POST['priority']) : '';
    $driver_license = isset($_POST['driver_license']) ? trim($_POST['driver_license']) : '';
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
    $order_date = date('Y-m-d H:i:s');
    $status = 'pending';

    if ($clinic_license && $item_name && $quantity > 0 && $priority && $driver_license) {
        $stmt = $conn->prepare("INSERT INTO orders_item (clinic_license, item_name, quantity, priority, driver_license, notes, order_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisssss", $clinic_license, $item_name, $quantity, $priority, $driver_license, $notes, $order_date, $status);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
    }
    $conn->close();
    exit();
}

// Only fetch distributor orders for drivers (from orders_item)
if (isset($_GET['driver_license'])) {
    $driver_license = trim($_GET['driver_license']);
    $orders = [];
    $stmt = $conn->prepare("SELECT *, 'distributor' AS source FROM orders_item WHERE driver_license = ? ORDER BY order_date DESC");
    $stmt->bind_param("s", $driver_license);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $orders[] = $row;
    }
    $stmt->close();
    echo json_encode($orders);
    $conn->close();
    exit();
}

// Fetch all orders from both orders_item (distributor) and orders (clinic)
$orders = [];
$sql1 = "SELECT *, 'distributor' AS source FROM orders_item";
$sql2 = "SELECT *, 'clinic' AS source FROM orders";
$res1 = $conn->query($sql1);
$res2 = $conn->query($sql2);
if ($res1) {
    while ($row = $res1->fetch_assoc()) {
        $orders[] = $row;
    }
}
if ($res2) {
    while ($row = $res2->fetch_assoc()) {
        $orders[] = $row;
    }
}
// Sort all orders by order_date DESC
usort($orders, function($a, $b) {
    return strtotime($b['order_date']) - strtotime($a['order_date']);
});
echo json_encode($orders);
$conn->close();
?>
