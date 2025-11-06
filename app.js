document.addEventListener('DOMContentLoaded', function() {
    const clinicId = 'CLINIC123'; // In real app, get from authentication
    let orders = [];
    
    // DOM Elements
    const ordersTableBody = document.getElementById('ordersTableBody');
    const newOrderBtn = document.getElementById('newOrderBtn');
    const orderModal = document.getElementById('orderModal');
    const statusFilter = document.getElementById('statusFilter');
    const priorityFilter = document.getElementById('priorityFilter');
    
    // Event Listeners
    newOrderBtn.addEventListener('click', showNewOrderModal);
    statusFilter.addEventListener('change', filterOrders);
    priorityFilter.addEventListener('change', filterOrders);
    
    // Load orders when page loads
    loadOrders();
    
    async function loadOrders() {
        try {
            const response = await fetch(`/api/orders/clinic/${clinicId}`);
            if (!response.ok) throw new Error('Failed to fetch orders');
            
            orders = await response.json();
            renderOrders(orders);
        } catch (error) {
            console.error('Error loading orders:', error);
            alert('Error loading orders. Please try again.');
        }
    }
    
    function renderOrders(ordersToRender) {
        ordersTableBody.innerHTML = '';
        
        if (ordersToRender.length === 0) {
            ordersTableBody.innerHTML = '<tr><td colspan="6">No orders found</td></tr>';
            return;
        }
        
        ordersToRender.forEach(order => {
            const row = document.createElement('tr');
            row.dataset.orderId = order.orderId;
            
            // Format date
            const orderDate = new Date(order.date);
            const formattedDate = orderDate.toLocaleDateString();
            
            // Count total items
            const totalItems = order.items.reduce((sum, item) => sum + item.quantity, 0);
            
            row.innerHTML = `
                <td>${order.orderId}</td>
                <td>${formattedDate}</td>
                <td>${order.items.length} items (${totalItems} units)</td>
                <td class="status-${order.status.toLowerCase()}">${order.status}</td>
                <td class="priority-${order.priority.toLowerCase()}">${order.priority}</td>
                <td>
                    <button class="view-btn" data-order-id="${order.orderId}">View</button>
                    ${order.status === 'Pending' ? 
                        `<button class="cancel-btn" data-order-id="${order.orderId}">Cancel</button>` : ''}
                </td>
            `;
            
            ordersTableBody.appendChild(row);
        });
        
        // Add event listeners to buttons
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const orderId = e.target.dataset.orderId;
                viewOrderDetails(orderId);
            });
        });
        
        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const orderId = e.target.dataset.orderId;
                cancelOrder(orderId);
            });
        });
    }
    
    function filterOrders() {
        const statusFilterValue = statusFilter.value;
        const priorityFilterValue = priorityFilter.value;
        
        let filteredOrders = [...orders];
        
        if (statusFilterValue) {
            filteredOrders = filteredOrders.filter(order => order.status === statusFilterValue);
        }
        
        if (priorityFilterValue) {
            filteredOrders = filteredOrders.filter(order => order.priority === priorityFilterValue);
        }
        
        renderOrders(filteredOrders);
    }
    
    async function viewOrderDetails(orderId) {
        try {
            const response = await fetch(`/api/orders/${orderId}`);
            if (!response.ok) throw new Error('Failed to fetch order details');
            
            const order = await response.json();
            showOrderModal(order, false);
        } catch (error) {
            console.error('Error fetching order details:', error);
            alert('Error loading order details. Please try again.');
        }
    }
    
    function showNewOrderModal() {
        const modalContent = `
            <div class="modal-content">
                <span class="close-modal">&times;</span>
                <h2>Create New Order</h2>
                
                <form id="orderForm">
                    <div class="form-group">
                        <label for="priority">Priority:</label>
                        <select id="priority" name="priority" required>
                            <option value="Normal">Normal</option>
                            <option value="High">High</option>
                            <option value="Emergency">Emergency</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Delivery Address:</label>
                        <input type="text" name="street" placeholder="Street" required>
                        <input type="text" name="city" placeholder="City" required>
                        <input type="text" name="state" placeholder="State" required>
                        <input type="text" name="postalCode" placeholder="Postal Code" required>
                    </div>
                    
                    <div id="itemsContainer">
                        <div class="item-row">
                            <select name="itemName" required>
                                <option value="">Select medication</option>
                                <option value="Paracetamol">Paracetamol</option>
                                <option value="Ibuprofen">Ibuprofen</option>
                                <option value="Amoxicillin">Amoxicillin</option>
                            </select>
                            <input type="number" name="quantity" placeholder="Qty" min="1" required>
                            <input type="text" name="dosage" placeholder="Dosage (optional)">
                            <button type="button" class="remove-item">Remove</button>
                        </div>
                    </div>
                    
                    <button type="button" id="addItemBtn">Add Another Item</button>
                    
                    <div class="form-group">
                        <label for="notes">Notes:</label>
                        <textarea id="notes" name="notes" rows="3"></textarea>
                    </div>
                    
                    <button type="submit">Submit Order</button>
                </form>
            </div>
        `;
        
        orderModal.innerHTML = modalContent;
        orderModal.style.display = 'block';
        
        // Add event listeners
        document.querySelector('.close-modal').addEventListener('click', () => {
            orderModal.style.display = 'none';
        });
        
        document.getElementById('addItemBtn').addEventListener('click', addItemRow);
        
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.target.closest('.item-row').remove();
            });
        });
        
        document.getElementById('orderForm').addEventListener('submit', submitOrder);
    }
    
    function addItemRow() {
        const itemsContainer = document.getElementById('itemsContainer');
        const newItemRow = document.createElement('div');
        newItemRow.className = 'item-row';
        newItemRow.innerHTML = `
            <select name="itemName" required>
                <option value="">Select medication</option>
                <option value="Paracetamol">Paracetamol</option>
                <option value="Ibuprofen">Ibuprofen</option>
                <option value="Amoxicillin">Amoxicillin</option>
            </select>
            <input type="number" name="quantity" placeholder="Qty" min="1" required>
            <input type="text" name="dosage" placeholder="Dosage (optional)">
            <button type="button" class="remove-item">Remove</button>
        `;
        
        itemsContainer.appendChild(newItemRow);
        
        // Add event listener to remove button
        newItemRow.querySelector('.remove-item').addEventListener('click', (e) => {
            e.target.closest('.item-row').remove();
        });
    }
    
    async function submitOrder(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        
        // Get all items
        const items = [];
        document.querySelectorAll('.item-row').forEach(row => {
            items.push({
                name: row.querySelector('[name="itemName"]').value,
                quantity: parseInt(row.querySelector('[name="quantity"]').value),
                dosage: row.querySelector('[name="dosage"]').value
            });
        });
        
        const orderData = {
            clinicId: clinicId,
            items: items,
            priority: form.querySelector('[name="priority"]').value,
            deliveryAddress: {
                street: form.querySelector('[name="street"]').value,
                city: form.querySelector('[name="city"]').value,
                state: form.querySelector('[name="state"]').value,
                postalCode: form.querySelector('[name="postalCode"]').value
            },
            notes: form.querySelector('[name="notes"]').value
        };
        
        try {
            const response = await fetch('/api/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(orderData)
            });
            
            if (!response.ok) throw new Error('Failed to submit order');
            
            const newOrder = await response.json();
            orders.unshift(newOrder); // Add to beginning of array
            renderOrders(orders);
            orderModal.style.display = 'none';
            alert('Order submitted successfully!');
        } catch (error) {
            console.error('Error submitting order:', error);
            alert('Error submitting order. Please try again.');
        }
    }
    
    async function cancelOrder(orderId) {
        if (!confirm('Are you sure you want to cancel this order?')) return;
        
        try {
            const response = await fetch(`/api/orders/${orderId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ status: 'Cancelled' })
            });
            
            if (!response.ok) throw new Error('Failed to cancel order');
            
            // Update local orders array
            const orderIndex = orders.findIndex(o => o.orderId === orderId);
            if (orderIndex !== -1) {
                orders[orderIndex].status = 'Cancelled';
                renderOrders(orders);
            }
            
            alert('Order cancelled successfully');
        } catch (error) {
            console.error('Error cancelling order:', error);
            alert('Error cancelling order. Please try again.');
        }
    }
    
    function showOrderModal(order, editable) {
        const modalContent = `
            <div class="modal-content">
                <span class="close-modal">&times;</span>
                <h2>Order Details: ${order.orderId}</h2>
                
                <div class="order-details">
                    <p><strong>Date:</strong> ${new Date(order.date).toLocaleString()}</p>
                    <p><strong>Status:</strong> <span class="status-${order.status.toLowerCase()}">${order.status}</span></p>
                    <p><strong>Priority:</strong> <span class="priority-${order.priority.toLowerCase()}">${order.priority}</span></p>
                    
                    <h3>Items:</h3>
                    <ul class="items-list">
                        ${order.items.map(item => `
                            <li>
                                ${item.name} - ${item.quantity} units
                                ${item.dosage ? `(${item.dosage})` : ''}
                            </li>
                        `).join('')}
                    </ul>
                    
                    <h3>Delivery Address:</h3>
                    <p>${order.deliveryAddress.street}<br>
                    ${order.deliveryAddress.city}, ${order.deliveryAddress.state}<br>
                    ${order.deliveryAddress.postalCode}</p>
                    
                    ${order.notes ? `<h3>Notes:</h3><p>${order.notes}</p>` : ''}
                </div>
            </div>
        `;
        
        orderModal.innerHTML = modalContent;
        orderModal.style.display = 'block';
        
        // Add event listener to close button
        document.querySelector('.close-modal').addEventListener('click', () => {
            orderModal.style.display = 'none';
        });
    }
});