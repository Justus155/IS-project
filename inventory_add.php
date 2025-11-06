<?php
// inventory_add.php: Add item to distributor stock table
include_once('dbconnect/connect.php');
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = isset($_POST['item_name']) ? trim($_POST['item_name']) : '';
    $quantity = isset($_POST['item_quantity']) ? intval($_POST['item_quantity']) : 0;
    $description = isset($_POST['item_description']) ? trim($_POST['item_description']) : '';
    $next_stock = isset($_POST['item_next_stock']) ? $_POST['item_next_stock'] : null;
    if ($item_name === '' || $quantity < 0 || $description === '') {
        echo json_encode(['success' => false, 'error' => 'All fields are required and quantity must be non-negative.']);
        exit();
    }
    // Prevent duplicate item names
    $check = $conn->prepare('SELECT item_name FROM stock WHERE item_name = ?');
    $check->bind_param('s', $item_name);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Item already exists in stock.']);
        exit();
    }
    $check->close();
    $stmt = $conn->prepare('INSERT INTO stock (item_name, quantity, description, next_stock) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('siss', $item_name, $quantity, $description, $next_stock);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
}
?>
