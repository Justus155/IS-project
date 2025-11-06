<?php
include_once('dbconnect/connect.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check for JSON request
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true);
        $item_name = trim($input['select_name'] ?? '');
        $clinic_license = trim($input['clinic_license'] ?? '');
        $quantity = intval($input['quantity'] ?? 0);
        $priority = trim($input['priority'] ?? '');
    } else {
        // Fallback to form POST
        $item_name = trim($_POST['select_name'] ?? '');
        $clinic_license = trim($_POST['clinic_license'] ?? '');
        $quantity = intval($_POST['quantity'] ?? 0);
        $priority = trim($_POST['priority'] ?? '');
    }
    $order_date = date('Y-m-d H:i:s');
    $status = 'pending';
    
    // Validate required fields
    if (empty($item_name) || empty($clinic_license) || $quantity <= 0 || empty($priority)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit();
    }

    try {
        // Insert order into the database
        $stmt = $conn->prepare("INSERT INTO `orders` (`item_name`, `clinic_license`, `quantity`, `priority`, `order_date`, `status`) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisss", $item_name, $clinic_license, $quantity, $priority, $order_date, $status);
        
        if ($stmt->execute()) {
            // Success response
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true, 
                'order_id' => $stmt->insert_id,
                'message' => 'Order placed successfully'
            ]);
        } else {
            throw new Exception('Database error: ' . $stmt->error);
        }
    } catch (Exception $e) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    } finally {
        $stmt->close();
        $conn->close();
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place New Order - Clinic Portal</title>
    <link rel="stylesheet" href="style/clinic_order.css">
    <style>
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button[type="submit"] {
            background: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button[type="submit"]:hover {
            background: #45a049;
        }
        .back-button {
            display: inline-block;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
        }
        .back-button:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Place New Order</h2>
        <form method="POST" action="" id="orderForm">
            <div class="form-group">
                <label for="itemSelect">Select Item:</label>
                <select id="itemSelect" name="select_name" required>
                    <option value="">-- Select Item --</option>
                    <?php
                    // Reconnect to database for the select options
                    include_once('dbconnect/connect.php');
                    $inv_res = $conn->query("SELECT item_name, quantity FROM inventory");
                    $stock_res = $conn->query("SELECT item_name, quantity FROM stock");
                    $added = [];
                    while ($row = $inv_res->fetch_assoc()) {
                        $added[$row['item_name']] = true;
                        echo '<option value="' . htmlspecialchars($row['item_name']) . '">' 
                            . htmlspecialchars($row['item_name']) . ' (Clinic: ' 
                            . intval($row['quantity']) . ')</option>';
                    }
                    while ($row = $stock_res->fetch_assoc()) {
                        if (!isset($added[$row['item_name']])) {
                            echo '<option value="' . htmlspecialchars($row['item_name']) . '">' 
                                . htmlspecialchars($row['item_name']) . ' (Distributor: ' 
                                . intval($row['quantity']) . ')</option>';
                        }
                    }
                    $conn->close();
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="clinic_license">Clinic License</label>
                <input type="text" name="clinic_license" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" required>
            </div>
            <div class="form-group">
                <label for="priority">Priority:</label>
                <select id="priority" name="priority" required>
                    <option value="routine">Routine</option>
                    <option value="refill">Refill</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            <button type="submit" name="submit">Place Order</button>
        </form>
        <a href="clinic.php" class="back-button">← Back to Clinic Portal</a>
    </div>
    <script>
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
            const payload = {
                select_name: document.getElementById('itemSelect').value,
                clinic_license: document.querySelector('input[name="clinic_license"]').value,
                quantity: document.getElementById('quantity').value,
                priority: document.getElementById('priority').value
            };
            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert(data.message + ' Order ID: ' + data.order_id);
                    this.reset();
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                alert('Error: ' + error.message);
                console.error('Error:', error);
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Place Order';
            });
        });
    </script>
</body>
</html>