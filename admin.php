<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Bookings</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h1 { color: #2563eb; margin-bottom: 30px; text-align: center; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; padding: 20px; border-radius: 10px; text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; }
        .stat-label { opacity: 0.9; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8fafc; font-weight: 600; color: #374151; }
        tr:hover { background: #f9fafb; }
        .status { padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .status.pending { background: #fef3c7; color: #92400e; }
        .status.confirmed { background: #d1fae5; color: #065f46; }
        .status.completed { background: #dbeafe; color: #1e40af; }
        .status.cancelled { background: #fee2e2; color: #991b1b; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.85rem; margin: 2px; }
        .btn-confirm { background: #10b981; color: white; }
        .btn-complete { background: #3b82f6; color: white; }
        .btn-cancel { background: #ef4444; color: white; }
        .search-box { width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; margin-bottom: 20px; font-size: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Admin Panel - Service Bookings</h1>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number" id="total-bookings">0</div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="pending-bookings">0</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="confirmed-bookings">0</div>
                <div class="stat-label">Confirmed</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="completed-bookings">0</div>
                <div class="stat-label">Completed</div>
            </div>
        </div>

        <input type="text" class="search-box" placeholder="Search bookings by customer name, service, or phone..." id="search-input">

        <table id="bookings-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Worker</th>
                    <th>Date & Time</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="bookings-tbody">
                <!-- Bookings will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        let allBookings = [];

        // Load bookings
        function loadBookings() {
            fetch('get_bookings.php')
                .then(response => response.json())
                .then(data => {
                    allBookings = data;
                    displayBookings(data);
                    updateStats(data);
                });
        }

        function displayBookings(bookings) {
            const tbody = document.getElementById('bookings-tbody');
            tbody.innerHTML = bookings.map(booking => `
                <tr>
                    <td>#${booking.id}</td>
                    <td>${booking.customer_name}</td>
                    <td>${booking.service_name}</td>
                    <td>${booking.worker_name}</td>
                    <td>${booking.booking_date} ${booking.booking_time}</td>
                    <td>${booking.customer_phone}</td>
                    <td><span class="status ${booking.status}">${booking.status}</span></td>
                    <td>
                        ${booking.status === 'pending' ? `<button class="btn btn-confirm" onclick="updateStatus(${booking.id}, 'confirmed')">Confirm</button>` : ''}
                        ${booking.status === 'confirmed' ? `<button class="btn btn-complete" onclick="updateStatus(${booking.id}, 'completed')">Complete</button>` : ''}
                        ${booking.status !== 'cancelled' && booking.status !== 'completed' ? `<button class="btn btn-cancel" onclick="updateStatus(${booking.id}, 'cancelled')">Cancel</button>` : ''}
                    </td>
                </tr>
            `).join('');
        }

        function updateStats(bookings) {
            document.getElementById('total-bookings').textContent = bookings.length;
            document.getElementById('pending-bookings').textContent = bookings.filter(b => b.status === 'pending').length;
            document.getElementById('confirmed-bookings').textContent = bookings.filter(b => b.status === 'confirmed').length;
            document.getElementById('completed-bookings').textContent = bookings.filter(b => b.status === 'completed').length;
        }

        function updateStatus(bookingId, newStatus) {
            const formData = new FormData();
            formData.append('booking_id', bookingId);
            formData.append('status', newStatus);

            fetch('update_booking_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadBookings(); // Reload bookings
                } else {
                    alert('Failed to update status');
                }
            });
        }

        // Search functionality
        document.getElementById('search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const filteredBookings = allBookings.filter(booking => 
                booking.customer_name.toLowerCase().includes(searchTerm) ||
                booking.service_name.toLowerCase().includes(searchTerm) ||
                booking.customer_phone.includes(searchTerm) ||
                booking.worker_name.toLowerCase().includes(searchTerm)
            );
            displayBookings(filteredBookings);
        });

        // Load bookings on page load
        loadBookings();
    </script>
</body>
</html>