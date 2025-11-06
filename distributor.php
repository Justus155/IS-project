<?php
session_start();
include_once('dbconnect/connect.php');
// Check if user is logged in
if (!isset($_SESSION['distributor_logged_in'])) {
    header("Location: distributor_in.php");
    exit();
}
$distributor_license = isset($_SESSION['distributor_license']) ? $_SESSION['distributor_license'] : '';
// Remove inventory insert from here, move to inventory_api.php for AJAX
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distributor Portal</title>
    <link rel="stylesheet" href="style/interfaceStyle.css">
</head>
<body>
<?php if (isset($_GET['added'])): ?>
<script>alert('Inventory item added successfully!');</script>
<?php endif; ?>
    <header>
        <div class="container">
            <h1>Distributor Portal</h1>
            <nav>
                <ul>
                    <li><a href="#dashboard">Dashboard</a></li>
                    <li><a href="#orders">Manage Orders</a></li>
                    <li><a href="#inventory">Distribution Inventory</a></li>
                    <li><a href="#drivers">Drivers & Logistics</a></li>
                    <li><a href="#reports">Reports</a></li>
                    <li><a href="#profile">Organization Profile</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($distributor_license); ?> </span>  <a href="home.html"><button>Logout</button></a>
            </div>
        </div>
    </header>

    <main class="container">
        <section id="dashboard" class="module-section active">
            <h2>Distributor Dashboard</h2>
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>New Orders Pending</h3>
                    <p id="pendingOrdersCount">Loading...</p>
                    <button onclick="showSection('orders')">View Orders</button>
                </div>
                <div class="dashboard-card">
                    <h3>Inventory Levels</h3>
                    <p id="criticalInventory">Loading...</p>
                    <p id="lowStockInventory">Loading...</p>
                    <button onclick="showSection('inventory')">View Inventory</button>
                </div>
                <div class="dashboard-card">
                    <h3>Drivers On-Duty</h3>
                    <p>Available: 8</p>
                    <p>Delivering: 4</p>
                    <button onclick="showSection('drivers')">View Drivers</button>
                </div>
                <div class="dashboard-card">
                    <h3>Recent Deliveries</h3>
                    <p>Completed Today: 10</p>
                    <p>Upcoming: 7</p>
                    <button onclick="showSection('drivers')">View Logistics</button>
                </div>
            </div>
        </section>

        <section id="orders" class="module-section">
            <h2>Manage Orders</h2>
            <div class="order-controls">
                <input type="text" id="orderSearch" placeholder="Search orders..." class="search-input">
                <select id="orderStatusFilter" class="filter-select">
                    <option value="">Filter by Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="dispatched">Dispatched</option>
                    <option value="completed">Completed</option>
                </select>
                <form id="addOrderForm" class="form-inline">
                    <select id="orderClinic" required>
                        <option value="">Select Clinic (by License)</option>
                    </select>
                    <input type="text" id="orderItem" placeholder="Item to Order" required>
                    <input type="number" id="orderQuantity" placeholder="Quantity" min="1" required>
                    <select id="orderPriority" required>
                        <option value="Routine">Routine</option>
                        <option value="Refill">Refill</option>
                        <option value="Urgent">Urgent</option>
                    </select>
                    <select id="orderDriver" required>
                        <option value="">Assign Driver (by License)</option>
                    </select>
                    <input type="text" id="orderNotes" placeholder="Notes">
                    <button type="submit" class="add-button">Create New Order</button>
                </form>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Clinic/Destination</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody">
                    <!-- Orders will load here -->
                </tbody>
            </table>
        </section>

        <section id="inventory" class="module-section">
            <h2>Distribution Inventory</h2>
            <div class="inventory-controls">
                <input type="text" id="inventorySearch" placeholder="Search inventory..." class="search-input">
                <form id="addInventoryForm" class="form-inline">
                    <input type="text" id="itemName" name="item_name" placeholder="Item Name" required>
                    <input type="number" id="itemQuantity" name="item_quantity" placeholder="Quantity" min="0" required>
                    <input type="text" id="itemDescription" name="item_description" placeholder="Description" required>
                    <input type="date" id="itemNextStock" name="item_next_stock" placeholder="Next Stock">
                    <button type="submit" class="add-button">Add New Item</button>
                </form>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Next Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="inventoryTableBody">
                    <!-- Inventory will be loaded here -->
                </tbody>
            </table>
        </section>

        <section id="drivers" class="module-section">
            <h2>Drivers & Logistics</h2>
            <div class="driver-controls">
                <input type="text" placeholder="Search drivers..." class="search-input">
                <select class="filter-select">
                    <option value="">Filter by Status</option>
                    <option value="available">Available</option>
                    <option value="en-route">En Route</option>
                    <option value="off-duty">Off Duty</option>
                </select>
                <button class="add-button" id="addDriverBtnOrg" type="button">Add New Driver</button>
                <div id="driverSelectModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.4); z-index:1000; align-items:center; justify-content:center;">
                    <div style="background:#fff; padding:2em; border-radius:8px; min-width:300px; max-width:90vw;">
                        <h3>Select Recent Driver</h3>
                        <select id="recentDriverSelect" style="width:100%; padding:0.5em;">
                            <option value="">Loading...</option>
                        </select>
                        <div style="margin-top:1em; text-align:right;">
                            <button id="closeDriverModal">Cancel</button>
                            <button id="assignDriverBtn">Assign</button>
                        </div>
                    </div>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Driver Name</th>
                        <th>Contact</th>
                        <th>Vehicle No.</th>
                        <th>Status</th>
                        <th>Current Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Doe</td>
                        <td>+254711223344</td>
                        <td>KAB 123A</td>
                        <td class="status-available">Available</td>
                        <td>Warehouse</td>
                        <td><button>View Trips</button><button>Assign</button></td>
                    </tr>
                    <tr>
                        <td>Jane Smith</td>
                        <td>+254722334455</td>
                        <td>KCD 456B</td>
                        <td class="status-dispatched">En Route</td>
                        <td>Nairobi CBD</td>
                        <td><button>View Trips</button><button>Message</button></td>
                    </tr>
                    <tr>
                        <td>Peter Green</td>
                        <td>+254733445566</td>
                        <td>KFG 789C</td>
                        <td class="status-available">Available</td>
                        <td>Depot B</td>
                        <td><button>View Trips</button><button>Assign</button></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="reports" class="module-section">
            <h2>Reports</h2>
            <div class="report-options">
                <button onclick="showStaticBarGraph()">Order Fulfilment Analysis</button>
            </div>
            <div class="report-display" id="reportDisplay">
                <p>Select a report option above to view its content.</p>
            </div>
        </section>

        <section id="profile" class="module-section">
            <h2>Organization Profile</h2>
            <form class="profile-form">
                <div class="form-group">
                    <label for="orgName">Distributor Name:</label>
                    <input type="text" id="orgName" name="orgName" value="Essential Medicine Distribution">
                </div>
                <div class="form-group">
                    <label for="orgAddress">Address:</label>
                    <input type="text" id="orgAddress" name="orgAddress" value="123 Supply Chain Rd, Nairobi">
                </div>
                <div class="form-group">
                    <label for="orgEmail">Email:</label>
                    <input type="email" id="orgEmail" name="orgEmail" value="info@essentialmeds.org">
                </div>
                <div class="form-group">
                    <label for="orgPhone">Phone:</label>
                    <input type="tel" id="orgPhone" name="orgPhone" value="+2547XXXXXXXX">
                </div>
                <button type="submit">Update Profile</button> </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Essential Medicines Supply Chain. All rights reserved.</p>
        </div>
    </footer>

    <script>
    // Section navigation
    function showSection(sectionId) {
        document.querySelectorAll('.module-section').forEach(section => {
            section.classList.remove('active');
        });
        document.getElementById(sectionId).classList.add('active');
        document.querySelectorAll('nav ul li a').forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${sectionId}`) {
                link.classList.add('active');
            }
        });
    }
    document.addEventListener('DOMContentLoaded', () => {
        // Navigation
        document.querySelectorAll('nav ul li a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = link.getAttribute('href').substring(1);
                showSection(targetId);
            });
        });
        document.querySelector('nav ul li a[href="#dashboard"]').classList.add('active');

        // --- Dashboard Counts ---
        function updateDashboardCounts(orders) {
            // Pending Orders
            const pendingCount = orders.filter(order => (order.status || '').toLowerCase() === 'pending').length;
            document.getElementById('pendingOrdersCount').textContent = pendingCount;

            // Inventory Levels
            fetch('stock_api.php')
                .then(res => res.json())
                .then(inventory => {
                    // Critical: quantity < 100
                    const critical = inventory.filter(item => parseInt(item.quantity) < 100).length;
                    // Low: 100 <= quantity < 1000
                    const low = inventory.filter(item => parseInt(item.quantity) >= 100 && parseInt(item.quantity) < 1000).length;
                    document.getElementById('criticalInventory').textContent = `Critical: ${critical}`;
                    document.getElementById('lowStockInventory').textContent = `Low: ${low}`;
                });
        }

        // --- Orders Interactivity ---
        function renderOrdersTable(orders) {
            const tbody = document.getElementById('ordersTableBody');
            tbody.innerHTML = '';
            orders.forEach((order, idx) => {
                // Determine order source and display fields accordingly
                const isClinicOrder = order.source === 'clinic';
                tbody.innerHTML += `
                    <tr>
                        <td>${order.order_id || ''}</td>
                        <td>${order.clinic_license || order.destination || ''}</td>
                        <td>${order.order_date || ''}</td>
                        <td>${order.status || ''}</td>
                        <td>${order.priority || ''}</td>
                        <td>
                            <span class="order-source-label" style="font-size:0.8em;color:#888;">${isClinicOrder ? 'Clinic' : 'Distributor'}</span>
                            <button class="view-order-btn" data-idx="${idx}">View</button>
                        </td>
                    </tr>
                `;
            });
            // Update dashboard counts after rendering orders
            updateDashboardCounts(orders);

            // Attach event listeners for view buttons
            document.querySelectorAll('.view-order-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const order = orders[this.getAttribute('data-idx')];
                    showOrderModal(order);
                });
            });
        }
        function fetchOrdersFromBackend() {
            fetch('orders_api.php')
                .then(response => response.json())
                .then (data => {
                    renderOrdersTable(data);
                });
        }
        fetchOrdersFromBackend();
        // Add more event listeners for order search/filter if needed

        // --- Add Order Form Submission with Driver Assignment ---
        document.getElementById('addOrderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const clinic = document.getElementById('orderClinic').value;
            const item = document.getElementById('orderItem').value;
            const quantity = document.getElementById('orderQuantity').value;
            const priority = document.getElementById('orderPriority').value;
            const driver = document.getElementById('orderDriver').value;
            const notes = document.getElementById('orderNotes').value;
            if (!clinic || !item || !quantity || !priority || !driver) {
                alert('Please fill all required fields and assign a driver.');
                return;
            }
            const formData = new URLSearchParams();
            formData.append('clinic_license', clinic);
            formData.append('item_name', item);
            formData.append('quantity', quantity);
            formData.append('priority', priority);
            formData.append('driver_license', driver);
            formData.append('notes', notes);
            formData.append('action', 'add'); // If your backend expects an action
            fetch('orders_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    fetchOrdersFromBackend();
                    this.reset();
                    alert('Order created and driver assigned successfully!');
                } else {
                    alert('Failed to create order: ' + (data.error || 'Unknown error'));
                }
            });
        });

        // --- Fetch clinics and drivers for order form ---
        // The dropdowns below show clinics and drivers by license for clarity
        function populateOrderFormSelects() {
            // Fetch clinics
            fetch('fetch_clinics_api.php')
                .then(res => res.json())
                .then(data => {
                    const clinicSelect = document.getElementById('orderClinic');
                    clinicSelect.innerHTML = '<option value="">Select Clinic (by License)</option>';
                    data.forEach(clinic => {
                        clinicSelect.innerHTML += `<option value="${clinic.license_number}">${clinic.license_number} - ${clinic.name}</option>`;
                    });
                });
            // Fetch drivers
            fetch('recent_drivers_api.php')
                .then(res => res.json())
                .then(data => {
                    const driverSelect = document.getElementById('orderDriver');
                    driverSelect.innerHTML = '<option value="">Assign Driver (by License)</option>';
                    data.forEach(driver => {
                        driverSelect.innerHTML += `<option value="${driver.license_number}">${driver.license_number} - ${driver.name}</option>`;
                    });
                });
        }
        // Only one DOMContentLoaded for populateOrderFormSelects
        populateOrderFormSelects();

        // --- Add New Driver: Show modal and fetch recent sign-in drivers ---
        document.getElementById('addDriverBtnOrg').addEventListener('click', function() {
            const modal = document.getElementById('driverSelectModal');
            const select = document.getElementById('recentDriverSelect');
            modal.style.display = 'flex';
            select.innerHTML = '<option value="">Loading...</option>';
            fetch('recent_drivers_api.php')
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        select.innerHTML = '<option value="">No recent drivers found</option>';
                    } else {
                        select.innerHTML = '<option value="">-- Select Driver --</option>';
                        data.forEach(driver => {
                            select.innerHTML += `<option value="${driver.license_number}">${driver.name} (${driver.license_number})</option>`;
                        });
                    }
                });
        });
        document.getElementById('closeDriverModal').onclick = function() {
            document.getElementById('driverSelectModal').style.display = 'none';
        };
        document.getElementById('assignDriverBtn').onclick = function() {
            const select = document.getElementById('recentDriverSelect');
            if (!select.value) {
                alert('Please select a driver.');
                return;
            }
            // Get selected driver details
            const selectedOption = select.options[select.selectedIndex];
            const driverText = selectedOption.text;
            const [name, license] = driverText.match(/^(.*?) \((.*?)\)$/).slice(1, 3);
            // Add new row to drivers table
            const table = document.querySelector('#drivers table tbody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>${name}</td>
                <td>-</td>
                <td>-</td>
                <td class="status-available">Available</td>
                <td>-</td>
                <td><button>View Trips</button><button>Assign</button></td>
            `;
            table.appendChild(newRow);
            alert('Driver ' + driverText + ' assigned!');
            document.getElementById('driverSelectModal').style.display = 'none';
        };

        // --- Modal for viewing order details ---
        function showOrderModal(order) {
            // Remove any existing modal
            const existing = document.getElementById('orderDetailModal');
            if (existing) existing.remove();
            // Create modal
            const modal = document.createElement('div');
            modal.id = 'orderDetailModal';
            modal.style.position = 'fixed';
            modal.style.top = '0';
            modal.style.left = '0';
            modal.style.width = '100vw';
            modal.style.height = '100vh';
            modal.style.background = 'rgba(0,0,0,0.4)';
            modal.style.display = 'flex';
            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
            modal.style.zIndex = '2000';
            modal.innerHTML = `
                <div style="background:#fff; padding:2em; border-radius:8px; min-width:300px; max-width:90vw; position:relative;">
                    <h3>Order Details</h3>
                    <p><strong>Order ID:</strong> ${order.order_id || ''}</p>
                    <p><strong>Clinic License:</strong> ${order.clinic_license || order.destination || ''}</p>
                    <p><strong>Order Date:</strong> ${order.order_date || ''}</p>
                    <p><strong>Status:</strong> ${order.status || ''}</p>
                    <p><strong>Priority:</strong> ${order.priority || ''}</p>
                    <p><strong>Item:</strong> ${order.item_name || 'N/A'} (${order.quantity || ''})</p>
                    <button id="closeOrderModal" style="margin-top:1em;">Close</button>
                </div>
            `;
            document.body.appendChild(modal);
            document.getElementById('closeOrderModal').onclick = function() {
                modal.remove();
            };
        }

        // --- Static Bargraph in Reports Section ---
        window.showStaticBarGraph = function() {
            const quantities = [6000,8000,2000,7600,4000,1000,3500];
            const clinics = [0,1,2,3,4,5,6];
            const canvasId = 'staticBarGraphCanvas';
            let display = document.getElementById('reportDisplay');
            display.innerHTML = `<canvas id="${canvasId}" width="600" height="400"></canvas>`;
            const ctx = document.getElementById(canvasId).getContext('2d');
            // Bar graph: X-axis = clinics, Y-axis = quantity
            ctx.clearRect(0,0,600,400);
            ctx.font = '14px Segoe UI';
            ctx.fillText('Order Quantity by Clinic', 200, 30);
            const maxQ = Math.max(...quantities);
            // Draw Y-axis
            ctx.beginPath();
            ctx.moveTo(50,50);
            ctx.lineTo(50,350);
            ctx.stroke();
            // Draw X-axis
            ctx.beginPath();
            ctx.moveTo(50,350);
            ctx.lineTo(550,350);
            ctx.stroke();
            // Draw bars
            for(let i=0; i<quantities.length; i++) {
                const x = 70 + i*70;
                const barHeight = (quantities[i]/maxQ)*250;
                const y = 350 - barHeight;
                ctx.fillStyle = '#3498db';
                ctx.fillRect(x, y, 40, barHeight);
                ctx.fillStyle = '#333';
                ctx.fillText(quantities[i], x, y-10);
                ctx.fillText('Clinic ' + clinics[i], x, 370);
            }
            ctx.fillText('No. of Clinics', 270, 390);
            ctx.save();
            ctx.translate(20, 200);
            ctx.rotate(-Math.PI/2);
            ctx.fillText('Quantity', 0, 0);
            ctx.restore();
        }
    });
    </script>
</body>
</html>