<?php
// order_status_api.php: Update order status (approve/reject) by driver
include_once('dbconnect/connect.php');
header('Content-Type: application/json');
if (!isset($_POST['order_id'], $_POST['action'])) {
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
    exit();
}
$order_id = $_POST['order_id'];
$action = $_POST['action'];
$reason = isset($_POST['reason']) ? $_POST['reason'] : null;
if ($action === 'approve') {
    // Update in both orders and orders_item tables
    $stmt1 = $conn->prepare("UPDATE orders SET status = 'approved' WHERE order_id = ?");
    $stmt1->bind_param('i', $order_id);
    $stmt2 = $conn->prepare("UPDATE orders_item SET status = 'approved' WHERE order_id = ?");
    $stmt2->bind_param('i', $order_id);
    $success1 = $stmt1->execute();
    $success2 = $stmt2->execute();
    $stmt1->close();
    $stmt2->close();
    if ($success1 || $success2) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    $conn->close();
    exit();
} elseif ($action === 'reject') {
    $stmt1 = $conn->prepare("UPDATE orders SET status = 'rejected', rejection_reason = ? WHERE order_id = ?");
    $stmt1->bind_param('si', $reason, $order_id);
    $stmt2 = $conn->prepare("UPDATE orders_item SET status = 'rejected', rejection_reason = ? WHERE order_id = ?");
    $stmt2->bind_param('si', $reason, $order_id);
    $success1 = $stmt1->execute();
    $success2 = $stmt2->execute();
    $stmt1->close();
    $stmt2->close();
    if ($success1 || $success2) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    $conn->close();
    exit();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid action']);
    exit();
}
?>
