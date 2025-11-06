<?php

session_start();
if (!isset($_SESSION['license_number'])) {
    header('Location: clinic_in.php');
    exit();
}
//for inventory
include('dbconnect/connect.php');
if(isset($_POST['submit'])) {
    $name = $_POST['itemName'];
    $quantity = $_POST['itemQuantity'];
    $unit = $_POST['itemUnit'];
    $expiry = $_POST['itemExpiry'];



    // Validate inputs
    if(empty($name) || empty($quantity) || empty($unit)) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } else {
        // Prepare and execute SQL query to insert inventory item
        try {
            $stmt = $conn->prepare("INSERT INTO `inventory`( `item_name`, `quantity`, `unit`, `expiry_date`) VALUES ( ?, ?, ?, ?)");
            $stmt->bind_param("siss", $name, $quantity, $unit, $expiry);
            if($stmt->execute()) {
                echo "<script>alert('Item added successfully!');</script>";
            } else {
                echo "<script>alert('Error adding item. Please try again.');</script>";
            }
        } catch(Exception $e) {
            echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
        }
    }
}
//for orders
// --- Activity Log: Log login event ---
if (!isset($_SESSION['activity_logged'])) {
    $license = $_SESSION['license_number'];
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO clinic_activity_log (license_number, activity, ip_address) VALUES (?, 'login', ?)");
    $stmt->bind_param("ss", $license, $ip);
    $stmt->execute();
    $_SESSION['activity_logged'] = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Portal</title>
    <link rel="stylesheet" href="style/clinic.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Clinic Portal</h1>
            <h2>Welcome</h2>
            <nav>
                <ul>
                    <li><a href="#dashboard">Dashboard</a></li>
                    <li><a href="#inventory">Inventory</a></li>
                    <li><a href="#orders">Orders</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <span>Welcome, Clinic Admin</span>
                <a href="clinic_in.php"><button>Logout</button></a>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- Dashboard Section -->
        <section id="dashboard" class="module-section active">
            <h2>Dashboard</h2>
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Critical Stock Items</h3>
                    <p id="dashboard-emergency-count">No critical items</p>
                    <button onclick="location.href='#inventory'">View Inventory</button>
                </div>
                <!-- Remove Today's Appointments/Services card -->
                <div class="dashboard-card">
                    <h3>Pending Orders</h3>
                    <p>No pending orders</p>
                    <button onclick="location.href='#orders'">View Orders</button>
                </div>
            </div>
            
            <div class="updates-section">
                <h3>Recent Activity</h3>
                <div id="activity-feed">
                    <p><strong>System</strong>: Portal initialized</p>
                    <small>Just now</small>
                </div>
            </div>
        </section>

        <!-- Inventory Section -->
        <section id="inventory" class="module-section">
            <h2>Clinic Inventory</h2>
            <div class="inventory-form">
                <h3>Add New Item</h3>
                <form id="inventoryForm" method="POST" action="clinic.php">
                    <div class="form-group">
                        <label for="itemName">Item Name</label>
                        <input type="text" id="itemName" name="itemName" required>
                    </div>
                    <div class="form-group">
                        <label for="itemQuantity">Quantity</label>
                        <input type="number" id="itemQuantity" name="itemQuantity" required>
                    </div>
                    <div class="form-group">
                        <label for="itemUnit">Description</label>
                        <input type="text" id="itemUnit" name="itemUnit" required>
                    </div>
                    <div class="form-group">
                        <label for="itemExpiry">Expiry Date</label>
                        <input type="date" id="itemExpiry" name="itemExpiry">
                    </div>
                    <button type="submit" name="submit">Add Item</button>
                </form>
            </div>
            <div class="inventory-controls">
                <input type="text" id="inventory-search" placeholder="Search inventory..." class="search-input">
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="inventory-table-body">
                    <!-- Inventory rows will be loaded here -->
                </tbody>
            </table>
        </section>

        <!-- Orders Section -->
<section id="orders" class="module-section">
    <h2>Order Management</h2>
    <!-- Order Create Form -->
    <div class="order-form">
        <a href="process_order.php"><button>Create New Order</a></button>
    </div>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Items</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>ORD001</td>
                <td>2023-10-10</td>
                <td>Paracetamol (10)</td>
                <td class="status-pending">Pending</td>
                <td>Normal</td>
                <td>
                    <button>View</button>
                </td>
            </tr>
        </tbody>
    </table>
</section>
<script src="app.js"></script>
<script>
    // Navigation and Section Management
    document.addEventListener('DOMContentLoaded', function() {
        // Function to show a specific section
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.module-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show the selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update active nav link
            document.querySelectorAll('nav a').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('active');
                }
            });
        }
        
        // Set up navigation click handlers
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const sectionId = this.getAttribute('href').substring(1);
                showSection(sectionId);
                
                // Optional: Update URL without reloading
                history.pushState(null, null, `#${sectionId}`);
            });
        });
        
        // Show the section based on URL hash on page load
        const initialSection = window.location.hash.substring(1) || 'dashboard';
        showSection(initialSection);
        
        // Handle browser back/forward buttons
        window.addEventListener('popstate', function() {
            const sectionId = window.location.hash.substring(1) || 'dashboard';
            showSection(sectionId);
        });
    });

    // Inventory fetch and update logic
    function fetchAndRenderInventory() {
        fetch('inventory_api.php')
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('inventory-table-body');
                tbody.innerHTML = '';
                let emergencyCount = 0;
                data.forEach((item, idx) => {
                    let status = 'Normal';
                    let statusClass = 'status-normal';
                    if (item.quantity < 50) {
                        status = 'Emergency';
                        statusClass = 'status-emergency';
                        emergencyCount++;
                    } else if (item.quantity > 100) {
                        status = 'Good';
                        statusClass = 'status-good';
                    } else {
                        status = 'Normal';
                        statusClass = 'status-normal';
                    }
                    tbody.innerHTML += `
                        <tr data-index="${idx}" data-item-name="${item.item_name}">
                            <td class="item-name">${item.item_name}</td>
                            <td class="item-quantity">${item.quantity}</td>
                            <td class="item-unit">${item.unit}</td>
                            <td class="item-expiry">${item.expiry_date || ''}</td>
                            <td class="${statusClass}">${status}</td>
                            <td>
                                <button class="edit-btn">Edit</button>
                                <button class="delete-btn">Delete</button>
                            </td>
                        </tr>
                    `;
                });
                // Update dashboard emergency count
                const emergencyElem = document.getElementById('dashboard-emergency-count');
                if (emergencyElem) {
                    emergencyElem.textContent = emergencyCount + ' critical item' + (emergencyCount === 1 ? '' : 's');
                }
            });
    }

    // Fetch and render recent login activities
    function fetchAndRenderActivities() {
        fetch('clinic_activity_api.php')
            .then(response => response.json())
            .then(data => {
                const feed = document.getElementById('activity-feed');
                if (!feed) return;
                feed.innerHTML = '';
                if (data.length === 0) {
                    feed.innerHTML = '<p>No recent login activity.</p>';
                    return;
                }
                data.forEach(act => {
                    let activityText = '';
                    if (act.activity === 'login') {
                        activityText = `<strong>Login</strong> from IP ${act.ip_address}`;
                    } else {
                        activityText = `<strong>${act.activity}</strong>`;
                    }
                    feed.innerHTML += `<p>${activityText}</p><small>${act.timestamp}</small>`;
                });
            });
    }

    // Inline edit/delete logic
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-btn')) {
            const row = e.target.closest('tr');
            const name = row.querySelector('.item-name').textContent;
            const qty = row.querySelector('.item-quantity').textContent;
            const unit = row.querySelector('.item-unit').textContent;
            const expiry = row.querySelector('.item-expiry').textContent;
            row.innerHTML = `
                <td><input type="text" value="${name}" class="edit-name" disabled></td>
                <td><input type="number" value="${qty}" class="edit-quantity"></td>
                <td><input type="text" value="${unit}" class="edit-unit"></td>
                <td><input type="date" value="${expiry}" class="edit-expiry"></td>
                <td></td>
                <td>
                    <button class="save-btn">Save</button>
                    <button class="cancel-btn">Cancel</button>
                </td>
            `;
        }
        if (e.target.classList.contains('cancel-btn')) {
            fetchAndRenderInventory();
        }
        if (e.target.classList.contains('save-btn')) {
            const row = e.target.closest('tr');
            const name = row.querySelector('.edit-name').value;
            const qty = row.querySelector('.edit-quantity').value;
            const unit = row.querySelector('.edit-unit').value;
            const expiry = row.querySelector('.edit-expiry').value;
            fetch('inventory_update.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `itemName=${encodeURIComponent(name)}&itemQuantity=${encodeURIComponent(qty)}&itemUnit=${encodeURIComponent(unit)}&itemExpiry=${encodeURIComponent(expiry)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    fetchAndRenderInventory();
                } else {
                    alert('Update failed: ' + (data.error || 'Unknown error'));
                }
            });
        }
        if (e.target.classList.contains('delete-btn')) {
            const row = e.target.closest('tr');
            const name = row.querySelector('.item-name').textContent;
            if (confirm('Are you sure you want to delete this item?')) {
                fetch('inventory_delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `itemName=${encodeURIComponent(name)}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        fetchAndRenderInventory();
                    } else {
                        alert('Delete failed: ' + (data.error || 'Unknown error'));
                    }
                });
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // ...existing navigation code...
        fetchAndRenderInventory();
        fetchAndRenderActivities();
        document.getElementById('inventoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('clinic.php', {
                method: 'POST',
                body: formData
            })
            .then(() => {
                fetchAndRenderInventory();
                this.reset();
            });
        });
        document.getElementById('inventory-search').addEventListener('input', function() {
            const val = this.value.toLowerCase();
            Array.from(document.querySelectorAll('#inventory-table-body tr')).forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
            });
        });
    });
    </script>
</body>
</html>