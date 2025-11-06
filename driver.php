<?php
session_start();
// Check if the user is logged in as a driver
if (!isset($_SESSION['driver_license'])) {
    header('Location: driver_in.php');
    exit();
}
$driver_license = isset($_SESSION['driver_license']) ? $_SESSION['driver_license'] : null;
if (!$driver_license) {
    header('Location: driver_in.php');
    exit();
}
// Fetch assigned distributor orders for this driver directly from the orders_item table
$orders = [];
include_once('dbconnect/connect.php');
$stmt = $conn->prepare("SELECT * FROM orders_item WHERE driver_license = ? AND (status = 'pending' OR status = 'assigned') ORDER BY order_date DESC");
$stmt->bind_param("s", $driver_license);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard</title>
    <link rel="stylesheet" href="style/driver.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>
<body>
    <div class="header">
        <h1>Driver Dashboard</h1>
        <div class="user-info">
            <img src="" alt="Driver">
            <span><?php echo htmlspecialchars($driver_license); ?></span>
            <a href="driver_in.php" class="logout-btn"><button>Logout</button></a>
        </div>
    </div>
    <div class="container">
        <h2>Assigned Orders</h2>
        <?php if (empty($orders)): ?>
            <div class="no-orders">You currently have no assigned orders.</div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <div class="order-card" data-order-id="<?php echo $order['order_id']; ?>">
                <div class="order-header">
                    <span class="order-id">Order #<?php echo htmlspecialchars($order['order_id']); ?></span>
                    <span class="order-status status-<?php echo strtolower($order['status']); ?>"><?php echo strtoupper($order['status']); ?></span>
                </div>
                <div class="order-details">
                    <div class="detail-group">
                        <h3>Pickup Location</h3>
                        <div class="detail-value">Warehouse</div>
                    </div>
                    <div class="detail-group">
                        <h3>Delivery Location</h3>
                        <div class="detail-value"><?php echo htmlspecialchars($order['clinic_license']); ?></div>
                    </div>
                    <div class="detail-group">
                        <h3>Items</h3>
                        <div class="detail-value"><?php echo htmlspecialchars($order['item_name']) . ' (' . intval($order['quantity']) . ')'; ?></div>
                    </div>
                    <div class="detail-group">
                        <h3>Priority</h3>
                        <div class="detail-value"><?php echo htmlspecialchars($order['priority']); ?></div>
                    </div>
                </div>
                <div class="action-buttons">
                    <button class="btn btn-reject">Reject</button>
                    <button class="btn btn-approve">Approve</button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <script>
    document.querySelectorAll('.btn-approve').forEach(button => {
        button.addEventListener('click', function() {
            const orderCard = this.closest('.order-card');
            const orderId = orderCard.getAttribute('data-order-id');
            fetch('order_status_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `order_id=${orderId}&action=approve`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Order approved successfully!');
                    // Show embedded map after approval
                    const mapDiv = document.createElement('div');
                    mapDiv.style.margin = '1em 0';
                    mapDiv.innerHTML = `
                        <h3>Delivery Route Map</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m28!1m12!1m3!1d3988.805408359292!2d36.87860902381004!3d-1.2910887986966402!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m13!3e0!4m5!1s0x182f1386f7a8ebf1%3A0xd556511a1b7f1ffb!2sKilimall%20pick-up%20station%20Buruburu%20phase%203%2C%20Nairobi!3m2!1d-1.2882529999999999!2d36.880895599999995!4m5!1s0x182f13e9aaac2bd1%3A0xa05de4b5dda910a8!2sBuruburu%2C%20Nairobi!3m2!1d-1.2922481!2d36.8815479!5e0!3m2!1sen!2ske!4v1752428664170!5m2!1sen!2ske" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <p style="font-size:0.9em;color:#888;">Map is for illustration. Actual route may vary.</p>
                    `;
                    orderCard.appendChild(mapDiv);
                    orderCard.style.display = '';
                } else {
                    alert('Failed to approve order: ' + (data.error || 'Unknown error'));
                }
            });
        });
    });
    document.querySelectorAll('.btn-reject').forEach(button => {
        button.addEventListener('click', function() {
            const orderCard = this.closest('.order-card');
            const orderId = orderCard.getAttribute('data-order-id');
            const reason = prompt('Please enter reason for rejection:');
            if (reason !== null) {
                fetch('order_status_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `order_id=${orderId}&action=reject&reason=${encodeURIComponent(reason)}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('Order rejected with reason: ' + reason);
                        orderCard.style.display = 'none';
                    } else {
                        alert('Failed to reject order: ' + (data.error || 'Unknown error'));
                    }
                });
            }
        });
    });
    </script>
</body>
</html>