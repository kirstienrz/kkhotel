<?php
include("includes/config.php");

// Require login
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];

    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Booking Cancelled',
                    text: 'Your booking has been successfully cancelled.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#D4AF37'
                }).then(() => {
                    window.location.href = 'my_bookings.php';
                });
            });
        </script>
        ";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to cancel booking. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#D4AF37'
                });
            });
        </script>
        ";
    }
}

// Fetch all bookings for this user
$stmt = $conn->prepare("SELECT b.id, b.check_in, b.check_out, b.guests, b.total_price, b.status, b.payment_method, b.created_at, r.room_number, r.type 
                        FROM bookings b 
                        JOIN rooms r ON b.room_id = r.id 
                        WHERE b.user_id = ?
                        ORDER BY b.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Count bookings by status
$stmt_stats = $conn->prepare("SELECT status, COUNT(*) as count FROM bookings WHERE user_id = ? GROUP BY status");
$stmt_stats->bind_param("i", $user_id);
$stmt_stats->execute();
$stats_result = $stmt_stats->get_result();
$stats = [];
while ($stat = $stats_result->fetch_assoc()) {
    $stats[$stat['status']] = $stat['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - KK Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-gold: #D4AF37;
            --dark-navy: #1a2332;
            --soft-gray: #f8f9fa;
            --text-dark: #2c3e50;
            --light-gold: rgba(212, 175, 55, 0.1);
            --success-green: #28a745;
            --warning-orange: #fd7e14;
            --danger-red: #dc3545;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--soft-gray) 0%, #e9ecef 100%);
            color: var(--text-dark);
            line-height: 1.6;
            margin: 0;
            min-height: 100vh;
        }

        .bookings-header {
            background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .bookings-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=2340&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .page-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-gold);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .stat-card.pending::before { background: var(--warning-orange); }
        .stat-card.confirmed::before { background: var(--success-green); }
        .stat-card.cancelled::before { background: var(--danger-red); }
        .stat-card.total::before { background: var(--primary-gold); }

        .stat-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }

        .stat-card.total .stat-icon { background: linear-gradient(135deg, var(--primary-gold), #B8860B); }
        .stat-card.confirmed .stat-icon { background: linear-gradient(135deg, var(--success-green), #20c997); }
        .stat-card.pending .stat-icon { background: linear-gradient(135deg, var(--warning-orange), #ffc107); }
        .stat-card.cancelled .stat-icon { background: linear-gradient(135deg, var(--danger-red), #e83e8c); }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            color: var(--dark-navy);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .bookings-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--light-gold);
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--dark-navy);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title i {
            color: var(--primary-gold);
            font-size: 1.5rem;
        }

        .filter-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.5rem 1.25rem;
            border: 2px solid #e9ecef;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 500;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-btn:hover, .filter-btn.active {
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            color: white;
            border-color: var(--primary-gold);
            transform: translateY(-2px);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin: 0;
            font-size: 0.95rem;
        }

        thead {
            background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
        }

        th {
            padding: 1.25rem 1rem;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            border: none;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f8f9fa;
        }

        tbody tr:hover {
            background: var(--light-gold);
        }

        td {
            padding: 1.5rem 1rem;
            border: none;
            vertical-align: middle;
            color: var(--text-dark);
        }

        .room-details {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .room-number {
            font-weight: 700;
            color: var(--dark-navy);
            font-size: 1.1rem;
            font-family: 'Playfair Display', serif;
        }

        .room-type {
            color: #6c757d;
            font-size: 0.85rem;
            font-style: italic;
        }

        .date-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .date-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .check-in {
            color: var(--success-green);
            font-weight: 500;
        }

        .check-out {
            color: var(--danger-red);
            font-weight: 500;
        }

        .guest-count {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6c757d;
            font-weight: 500;
        }

        .price-display {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--success-green);
            font-family: 'Playfair Display', serif;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-pending {
            background: rgba(253, 126, 20, 0.1);
            color: #fd7e14;
            border: 1px solid rgba(253, 126, 20, 0.3);
        }

        .status-confirmed {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success-green);
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger-red);
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .payment-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .payment-paid {
            color: var(--success-green);
            font-weight: 500;
        }

        .payment-unpaid {
            color: var(--warning-orange);
            font-weight: 500;
        }

        .btn-cancel {
            background: linear-gradient(135deg, var(--danger-red), #e83e8c);
            color: white;
            padding: 0.5rem 1.25rem;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6c757d;
        }

        .empty-icon {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: var(--light-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 3rem;
            color: var(--primary-gold);
        }

        .empty-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: var(--dark-navy);
        }

        .empty-description {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
            text-decoration: none;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .bookings-header {
                padding: 2rem 0;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .bookings-card {
                padding: 1.5rem;
                margin: 0 10px;
            }

            .card-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .filter-buttons {
                width: 100%;
                justify-content: center;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            th, td {
                padding: 1rem 0.75rem;
                font-size: 0.85rem;
            }

            .room-number {
                font-size: 1rem;
            }

            .price-display {
                font-size: 1.1rem;
            }
        }

        /* Loading States */
        .booking-row.cancelling {
            opacity: 0.6;
            transform: scale(0.98);
            transition: all 0.3s ease;
        }

        /* Animation for cards */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<!-- Bookings Header -->
<div class="bookings-header">
    <div class="header-content">
        <div class="container text-center">
            <h1 class="page-title">My Reservations</h1>
            <p class="page-subtitle">Manage your luxury hotel bookings with ease</p>
        </div>
    </div>
</div>

<div class="main-container">
    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card total fade-in" style="animation-delay: 0.1s">
            <div class="stat-icon">
                <i class="bi bi-list-ul"></i>
            </div>
            <div class="stat-number"><?= $result->num_rows ?></div>
            <div class="stat-label">Total Bookings</div>
        </div>
        
        <div class="stat-card confirmed fade-in" style="animation-delay: 0.2s">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-number"><?= isset($stats['confirmed']) ? $stats['confirmed'] : 0 ?></div>
            <div class="stat-label">Confirmed</div>
        </div>
        
        <div class="stat-card pending fade-in" style="animation-delay: 0.3s">
            <div class="stat-icon">
                <i class="bi bi-clock"></i>
            </div>
            <div class="stat-number"><?= isset($stats['pending']) ? $stats['pending'] : 0 ?></div>
            <div class="stat-label">Pending</div>
        </div>
        
        <div class="stat-card cancelled fade-in" style="animation-delay: 0.4s">
            <div class="stat-icon">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="stat-number"><?= isset($stats['cancelled']) ? $stats['cancelled'] : 0 ?></div>
            <div class="stat-label">Cancelled</div>
        </div>
    </div>

    <div class="bookings-card fade-in" style="animation-delay: 0.5s">
        <div class="card-header">
            <h2 class="card-title">
                <i class="bi bi-calendar-check"></i>
                Booking History
            </h2>
            <div class="filter-buttons">
                <button class="filter-btn active" data-status="all">All Bookings</button>
                <button class="filter-btn" data-status="pending">Pending</button>
                <button class="filter-btn" data-status="confirmed">Confirmed</button>
                <button class="filter-btn" data-status="cancelled">Cancelled</button>
            </div>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-container">
                <table id="bookingsTable">
                    <thead>
                        <tr>
                            <th><i class="bi bi-house-door me-2"></i>Room Details</th>
                            <th><i class="bi bi-calendar-range me-2"></i>Stay Dates</th>
                            <th><i class="bi bi-people me-2"></i>Guests</th>
                            <th><i class="bi bi-currency-dollar me-2"></i>Total Amount</th>
                            <th><i class="bi bi-info-circle me-2"></i>Status</th>
                            <th><i class="bi bi-credit-card me-2"></i>Payment</th>
                            <th><i class="bi bi-gear me-2"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Reset result pointer
                        $result->data_seek(0);
                        while ($row = $result->fetch_assoc()): 
                        ?>
                            <tr class="booking-row" data-status="<?= strtolower($row['status']); ?>">
                                <td>
                                    <div class="room-details">
                                        <div class="room-number">Room <?= htmlspecialchars($row['room_number']); ?></div>
                                        <div class="room-type"><?= htmlspecialchars($row['type']); ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="date-info">
                                        <div class="date-item check-in">
                                            <i class="bi bi-calendar-plus"></i>
                                            <?= date('M j, Y', strtotime($row['check_in'])); ?>
                                        </div>
                                        <div class="date-item check-out">
                                            <i class="bi bi-calendar-minus"></i>
                                            <?= date('M j, Y', strtotime($row['check_out'])); ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="guest-count">
                                        <i class="bi bi-person"></i>
                                        <?= htmlspecialchars($row['guests']); ?> 
                                        <?= $row['guests'] == 1 ? 'Guest' : 'Guests'; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="price-display">₱<?= number_format($row['total_price'], 2); ?></div>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= strtolower($row['status']); ?>">
                                        <?php if ($row['status'] == 'confirmed'): ?>
                                            <i class="bi bi-check-circle"></i>
                                        <?php elseif ($row['status'] == 'pending'): ?>
                                            <i class="bi bi-clock"></i>
                                        <?php else: ?>
                                            <i class="bi bi-x-circle"></i>
                                        <?php endif; ?>
                                        <?= ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="payment-info">
                                        <?php if ($row['payment_method']): ?>
                                            <i class="bi bi-credit-card"></i>
                                            <span class="payment-paid"><?= htmlspecialchars($row['payment_method']); ?></span>
                                        <?php else: ?>
                                            <i class="bi bi-exclamation-triangle"></i>
                                            <span class="payment-unpaid">Unpaid</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <form method="POST" class="cancel-form" onsubmit="return handleCancellation(event, <?= $row['id']; ?>);">
                                            <input type="hidden" name="booking_id" value="<?= $row['id']; ?>">
                                            <button type="submit" class="btn-cancel">
                                                <i class="bi bi-x-lg"></i>
                                                Cancel
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #6c757d; font-style: italic;">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <h3 class="empty-title">No Reservations Found</h3>
                <p class="empty-description">You haven't made any bookings yet. Discover our luxurious rooms and start planning your perfect getaway.</p>
                <a href="booking.php" class="btn-primary">
                    <i class="bi bi-search"></i>
                    Browse Available Rooms
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const bookingRows = document.querySelectorAll('.booking-row');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const status = this.dataset.status;

            // Show/hide rows based on filter
            bookingRows.forEach(row => {
                if (status === 'all' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
});

// Enhanced cancellation handler
function handleCancellation(event, bookingId) {
    event.preventDefault();
    
    const row = event.target.closest('tr');
    
    Swal.fire({
        title: 'Cancel Reservation?',
        text: 'Are you sure you want to cancel this booking? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Cancel Booking',
        cancelButtonText: 'Keep Reservation',
        customClass: {
            popup: 'luxury-popup',
            confirmButton: 'luxury-confirm-btn',
            cancelButton: 'luxury-cancel-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Add loading state
            row.classList.add('cancelling');
            
            // Show processing alert
            Swal.fire({
                title: 'Processing Cancellation...',
                text: 'Please wait while we cancel your reservation',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit the form
            event.target.submit();
        }
    });
    
    return false;
}

// Initialize fade-in animations
document.addEventListener('DOMContentLoaded', function() {
    const elements = document.querySelectorAll('.fade-in');
    
    elements.forEach((element, index) => {
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>

</body>
</html>