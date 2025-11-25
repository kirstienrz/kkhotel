<?php
include("../includes/config.php");

// Require login & admin check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Handle Update Booking
if (isset($_POST['update_booking'])) {
    $id = $_POST['id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = $_POST['guests'];
    $total_price = $_POST['total_price'];
    $status = $_POST['status'];
    $payment_method = $_POST['payment_method'];

    $stmt = $conn->prepare("UPDATE bookings SET check_in=?, check_out=?, guests=?, total_price=?, status=?, payment_method=? WHERE id=?");
    $stmt->bind_param("ssiissi", $check_in, $check_out, $guests, $total_price, $status, $payment_method, $id);
    $stmt->execute();
    $stmt->close();
}

// Handle Delete Booking
if (isset($_POST['delete_booking'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Fetch bookings
$query = "SELECT * FROM bookings ORDER BY id DESC";
$result = $conn->query($query);
if (!$result) {
    die("Query Failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            min-height: 100vh;
        }

        .page-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-left: 4px solid #2c3e50;
        }

        .page-header h1 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .page-header p {
            color: #6c757d;
            font-size: 16px;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card .icon {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-card .label {
            color: #6c757d;
            font-size: 14px;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .table-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            padding: 15px 12px;
            text-align: left;
            border-bottom: 2px solid #e9ecef;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f1f3f4;
            vertical-align: middle;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .price {
            font-weight: 600;
            color: #28a745;
            font-family: 'Courier New', monospace;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .btn-edit {
            background: #495057;
            color: white;
        }

        .btn-edit:hover {
            background: #343a40;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #c82333;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .no-data i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        /* SweetAlert2 Custom Styling */
        .swal2-popup {
            border-radius: 12px !important;
        }

        .swal2-title {
            color: #2c3e50 !important;
            font-weight: 600 !important;
        }

        .swal2-input, .swal2-select {
            border: 1px solid #e9ecef !important;
            border-radius: 6px !important;
            padding: 12px !important;
            font-size: 14px !important;
            margin: 8px 0 !important;
        }

        .swal2-input:focus, .swal2-select:focus {
            border-color: #2c3e50 !important;
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25) !important;
        }

        .swal2-confirm {
            background: #2c3e50 !important;
            border-radius: 6px !important;
        }

        .swal2-cancel {
            background: #6c757d !important;
            border-radius: 6px !important;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }
            
            .page-header {
                padding: 20px;
            }
            
            .page-header h1 {
                font-size: 24px;
            }
            
            .table-header {
                padding: 20px;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 12px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }
            
            .btn {
                padding: 6px 12px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>

<div class="main-container">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-calendar-check"></i> Booking Management</h1>
        <p>Manage all hotel bookings and reservations</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-cards">
        <?php
        // Calculate stats
        $total_bookings = $result->num_rows;
        $result->data_seek(0); // Reset result pointer
        
        $pending_count = 0;
        $confirmed_count = 0;
        $cancelled_count = 0;
        $total_revenue = 0;
        
        while ($row = $result->fetch_assoc()) {
            switch($row['status']) {
                case 'pending': $pending_count++; break;
                case 'confirmed': $confirmed_count++; break;
                case 'cancelled': $cancelled_count++; break;
            }
            if ($row['status'] === 'confirmed') {
                $total_revenue += $row['total_price'];
            }
        }
        $result->data_seek(0); // Reset again for table display
        ?>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="number"><?= $total_bookings; ?></div>
            <div class="label">Total Bookings</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <div class="number"><?= $confirmed_count; ?></div>
            <div class="label">Confirmed</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <div class="number"><?= $pending_count; ?></div>
            <div class="label">Pending</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-peso-sign"></i></div>
            <div class="number">₱<?= number_format($total_revenue, 0); ?></div>
            <div class="label">Revenue</div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list"></i> All Bookings
            </div>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-user"></i> User ID</th>
                        <th><i class="fas fa-bed"></i> Room ID</th>
                        <th><i class="fas fa-calendar-plus"></i> Check-in</th>
                        <th><i class="fas fa-calendar-minus"></i> Check-out</th>
                        <th><i class="fas fa-users"></i> Guests</th>
                        <th><i class="fas fa-peso-sign"></i> Total Price</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-credit-card"></i> Payment</th>
                        <th><i class="fas fa-clock"></i> Created</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $row['id']; ?></strong></td>
                                <td><?= $row['user_id']; ?></td>
                                <td><?= $row['room_id']; ?></td>
                                <td><?= date('M d, Y', strtotime($row['check_in'])); ?></td>
                                <td><?= date('M d, Y', strtotime($row['check_out'])); ?></td>
                                <td><?= $row['guests']; ?></td>
                                <td class="price">₱<?= number_format($row['total_price'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?= $row['status']; ?>">
                                        <?= ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?= ucfirst($row['payment_method']); ?></td>
                                <td><?= date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-edit" onclick="editBooking(<?= htmlspecialchars(json_encode($row)); ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                            <button type="submit" name="delete_booking" class="btn btn-delete">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="no-data">
                                <i class="fas fa-calendar-times"></i>
                                <h3>No bookings found</h3>
                                <p>There are currently no bookings in the system.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editBooking(booking) {
    Swal.fire({
        title: '<i class="fas fa-edit"></i> Edit Booking',
        html: `
            <div style="text-align: left;">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-calendar-plus"></i> Check-in Date
                    </label>
                    <input type="date" id="edit_check_in" value="${booking.check_in}" class="swal2-input" style="margin: 0; width: 100%;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-calendar-minus"></i> Check-out Date
                    </label>
                    <input type="date" id="edit_check_out" value="${booking.check_out}" class="swal2-input" style="margin: 0; width: 100%;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-users"></i> Number of Guests
                    </label>
                    <input type="number" id="edit_guests" value="${booking.guests}" min="1" class="swal2-input" style="margin: 0; width: 100%;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-peso-sign"></i> Total Price
                    </label>
                    <input type="number" step="0.01" id="edit_total_price" value="${booking.total_price}" min="0" class="swal2-input" style="margin: 0; width: 100%;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-info-circle"></i> Booking Status
                    </label>
                    <select id="edit_status" class="swal2-select" style="margin: 0; width: 100%;">
                        <option value="pending" ${booking.status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="confirmed" ${booking.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                        <option value="cancelled" ${booking.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-credit-card"></i> Payment Method
                    </label>
                    <input type="text" id="edit_payment_method" value="${booking.payment_method}" placeholder="e.g., Credit Card, Cash, PayPal" class="swal2-input" style="margin: 0; width: 100%;">
                </div>
            </div>
        `,
        width: 600,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-save"></i> Update Booking',
        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
        customClass: {
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        },
        preConfirm: () => {
            // Get form values
            const checkIn = document.getElementById('edit_check_in').value;
            const checkOut = document.getElementById('edit_check_out').value;
            const guests = document.getElementById('edit_guests').value;
            const totalPrice = document.getElementById('edit_total_price').value;
            const status = document.getElementById('edit_status').value;
            const paymentMethod = document.getElementById('edit_payment_method').value;
            
            // Validate form
            if (!checkIn || !checkOut || !guests || !totalPrice) {
                Swal.showValidationMessage('Please fill in all required fields');
                return false;
            }
            
            if (new Date(checkIn) >= new Date(checkOut)) {
                Swal.showValidationMessage('Check-out date must be after check-in date');
                return false;
            }
            
            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';
            
            const fields = {
                'id': booking.id,
                'check_in': checkIn,
                'check_out': checkOut,
                'guests': guests,
                'total_price': totalPrice,
                'status': status,
                'payment_method': paymentMethod,
                'update_booking': '1'
            };
            
            Object.keys(fields).forEach(key => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
            
            return true;
        }
    });
}

// Add some smooth transitions and effects
document.addEventListener('DOMContentLoaded', function() {
    // Add loading effect for buttons
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (this.type === 'submit' && this.name === 'delete_booking') {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
            }
        });
    });
});
</script>

<?php include("../includes/footer.php"); ?>
</body>
</html>