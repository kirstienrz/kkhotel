<?php
include("../includes/config.php");

// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Debugging helper for queries
function queryOrError($conn, $sql) {
    $result = $conn->query($sql);
    if (!$result) {
        die("SQL Error: " . $conn->error . " | Query: " . $sql);
    }
    return $result;
}


// Require login
if (!isset($_SESSION['user'])) {
    // Not logged in
    header("Location: ../auth/login.php");
    exit();
}

// Require admin role
if ($_SESSION['user']['role'] !== 'admin') {
    // Logged in but not admin
    echo "<script>alert('Access denied. Admins only.'); window.location='../index.php';</script>";
    exit();
}

// Fetch summary counts for dashboard
$rooms_count =queryOrError($conn,"SELECT COUNT(*) as total FROM rooms")->fetch_assoc()['total'];
$bookings_count = queryOrError($conn,"SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$users_count = queryOrError($conn,"SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

// Fetch data for charts
$users_result = queryOrError($conn,"SELECT role, COUNT(*) as count FROM users GROUP BY role");
$rooms_result = queryOrError($conn,"SELECT status, COUNT(*) as count FROM rooms GROUP BY status");
$bookings_result =queryOrError($conn,"SELECT status, COUNT(*) as count FROM bookings GROUP BY status");

// Prepare data for charts
$user_roles = [];
$user_counts = [];
while ($row = $users_result->fetch_assoc()) {
    $user_roles[] = $row['role'];
    $user_counts[] = $row['count'];
}

$room_statuses = [];
$room_counts = [];
while ($row = $rooms_result->fetch_assoc()) {
    $room_statuses[] = $row['status'];
    $room_counts[] = $row['count'];
}

$booking_statuses = [];
$booking_counts = [];
while ($row = $bookings_result->fetch_assoc()) {
    $booking_statuses[] = $row['status'];
    $booking_counts[] = $row['count'];
}

// Fetch monthly booking data for line chart
$monthly_bookings = queryOrError($conn,"
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
    FROM bookings 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month 
    ORDER BY month
");

$monthly_labels = [];
$monthly_data = [];
while ($row = $monthly_bookings->fetch_assoc()) {
    $monthly_labels[] = date('M Y', strtotime($row['month']));
    $monthly_data[] = $row['count'];
}

// NEW CHARTS DATA - Using similar variable naming pattern
// Revenue by room type
$revenue_result = queryOrError($conn, "
    SELECT r.type AS name, SUM(b.total_price) AS revenue
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.status = 'confirmed'
    GROUP BY r.type
");


$revenue_labels = [];
$revenue_data = [];
while ($row = $revenue_result->fetch_assoc()) {
    $revenue_labels[] = $row['name'];
    $revenue_data[] = $row['revenue'];
}

// Occupancy rate data
$occupancy_result = queryOrError($conn,"
    SELECT 
        DATE_FORMAT(check_in, '%Y-%m') as month,
        ROUND(
            (COUNT(DISTINCT room_id) / NULLIF((SELECT COUNT(*) FROM rooms WHERE status = 'available'), 0)) * 100, 1
        ) as rate
    FROM bookings 
    WHERE status = 'confirmed' 
    AND check_in >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month 
    ORDER BY month
");

$occupancy_labels = [];
$occupancy_data = [];
while ($row = $occupancy_result->fetch_assoc()) {
    $occupancy_labels[] = date('M Y', strtotime($row['month']));
    $occupancy_data[] = $row['rate'];
}

// Booking sources data
$sources_result = queryOrError($conn, "
    SELECT 'Website' AS booking_source, COUNT(*) AS count
    FROM bookings
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY booking_source
");


$sources_labels = [];
$sources_data = [];
while ($row = $sources_result->fetch_assoc()) {
    $sources_labels[] = $row['booking_source'];
    $sources_data[] = $row['count'];
}

// Handle report download
// if (isset($_POST['download_report'])) {
//     require('../fpdf/fpdf.php'); // make sure tama yung path

//     $pdf = new FPDF();
//     $pdf->AddPage();
//     $pdf->SetFont('Arial','B',16);

//     // Title
//     $pdf->Cell(0,10,'KK Hotel Management Report',0,1,'C');
//     $pdf->SetFont('Arial','',12);
//     $pdf->Cell(0,10,'Date: '.date('Y-m-d'),0,1,'C');
//     $pdf->Ln(10);

//     // Summary
//     $pdf->SetFont('Arial','B',12);
//     $pdf->Cell(0,10,'SUMMARY STATISTICS',0,1);
//     $pdf->SetFont('Arial','',12);
//     $pdf->Cell(0,10,'Total Rooms: ' . $rooms_count,0,1);
//     $pdf->Cell(0,10,'Total Bookings: ' . $bookings_count,0,1);
//     $pdf->Cell(0,10,'Total Users: ' . $users_count,0,1);
//     $total_revenue = $conn->query("SELECT SUM(total_price) as revenue FROM bookings WHERE status='confirmed'")->fetch_assoc()['revenue'] ?? 0;
//     $pdf->Cell(0,10,'Total Revenue: ₱' . number_format($total_revenue, 2),0,1);

//     // Output as PDF
//     $pdf->Output('D', 'hotel_report_'.date('Y-m-d').'.pdf');
//     exit();
// }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - KK Hotel</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            border-left: 4px solid #343a40;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header h1 {
            font-size: 28px;
            color: #343a40;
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
            border-top: 3px solid #343a40;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .stat-card .icon {
            font-size: 24px;
            color: #343a40;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #343a40;
            margin-bottom: 5px;
        }

        .stat-card .label {
            color: #6c757d;
            font-size: 14px;
        }

        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .chart-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
            color: #343a40;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-body {
            padding: 20px;
            height: 300px;
            position: relative;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .action-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 4px solid #343a40;
        }

        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background: #f8f9fa;
        }

        .action-card .icon {
            font-size: 32px;
            color: #343a40;
            margin-bottom: 15px;
        }

        .action-card .title {
            font-size: 18px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 10px;
        }

        .action-card .description {
            color: #6c757d;
            font-size: 14px;
        }

        .download-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
        }

        .download-btn:hover {
            background: #218838;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }
            
            .page-header {
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .page-header h1 {
                font-size: 24px;
            }
            
            .charts-container {
                grid-template-columns: 1fr;
            }
            
            .chart-body {
                height: 250px;
            }
            
            .stats-cards, .quick-actions {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>

<div class="main-container">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['user']['name']); ?>! Here's an overview of your hotel management.</p>
        </div>
        <form method="post">
            <button onclick="window.print()" type="submit" name="download_report" class="download-btn">
                <i class="fas fa-download"></i> Download Report
            </button>

        </form>
    </div>

    <!-- Stats Cards -->
    <div class="stats-cards">
        <a href="manage_rooms.php" style="text-decoration: none;">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-bed"></i></div>
                <div class="number"><?= $rooms_count; ?></div>
                <div class="label">Total Rooms</div>
            </div>
        </a>
        
        <a href="manage_bookings.php" style="text-decoration: none;">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-calendar-check"></i></div>
                <div class="number"><?= $bookings_count; ?></div>
                <div class="label">Total Bookings</div>
            </div>
        </a>
        
        <a href="manage_users.php" style="text-decoration: none;">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-users"></i></div>
                <div class="number"><?= $users_count; ?></div>
                <div class="label">Total Users</div>
            </div>
        </a>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-peso-sign"></i></div>
            <div class="number">
                <?php
                $revenue_result = $conn->query("SELECT SUM(total_price) as revenue FROM bookings WHERE status='confirmed'");
                $revenue = $revenue_result->fetch_assoc()['revenue'] ?? 0;
                echo '₱' . number_format($revenue, 0);
                ?>
            </div>
            <div class="label">Total Revenue</div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-container">
        <!-- User Distribution Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-pie"></i> User Distribution
                </div>
            </div>
            <div class="chart-body">
                <canvas id="userChart"></canvas>
            </div>
        </div>

        <!-- Room Status Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-bar"></i> Room Status
                </div>
            </div>
            <div class="chart-body">
                <canvas id="roomChart"></canvas>
            </div>
        </div>

        <!-- Booking Status Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-bar"></i> Booking Status
                </div>
            </div>
            <div class="chart-body">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>

        <!-- Monthly Bookings Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-line"></i> Monthly Bookings
                </div>
            </div>
            <div class="chart-body">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- NEW CHARTS -->
        <!-- Revenue by Room Type Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-bar"></i> Revenue by Room Type
                </div>
            </div>
            <div class="chart-body">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Occupancy Rate Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-line"></i> Occupancy Rate
                </div>
            </div>
            <div class="chart-body">
                <canvas id="occupancyChart"></canvas>
            </div>
        </div>

        <!-- Booking Sources Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-pie"></i> Booking Sources
                </div>
            </div>
            <div class="chart-body">
                <canvas id="sourcesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="manage_rooms.php" style="text-decoration: none;">
            <div class="action-card">
                <div class="icon"><i class="fas fa-bed"></i></div>
                <div class="title">Manage Rooms</div>
                <div class="description">Add, edit, or remove hotel rooms</div>
            </div>
        </a>
        
        <a href="manage_bookings.php" style="text-decoration: none;">
            <div class="action-card">
                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="title">Manage Bookings</div>
                <div class="description">View and manage all reservations</div>
            </div>
        </a>
        
        <a href="manage_users.php" style="text-decoration: none;">
            <div class="action-card">
                <div class="icon"><i class="fas fa-user-cog"></i></div>
                <div class="title">Manage Users</div>
                <div class="description">Administer user accounts and roles</div>
            </div>
        </a>
        
        <a href="../index.php" style="text-decoration: none;">
            <div class="action-card">
                <div class="icon"><i class="fas fa-home"></i></div>
                <div class="title">View Website</div>
                <div class="description">Go to the main hotel website</div>
            </div>
        </a>
    </div>
</div>

<script>
// User Distribution Pie Chart
const userCtx = document.getElementById('userChart').getContext('2d');
const userChart = new Chart(userCtx, {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_map('ucfirst', $user_roles)); ?>,
        datasets: [{
            data: <?= json_encode($user_counts); ?>,
            backgroundColor: [
                '#343a40',
                '#6c757d',
                '#28a745'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            },
            title: {
                display: true,
                text: 'User Roles Distribution'
            }
        }
    }
});

// Room Status Bar Chart
const roomCtx = document.getElementById('roomChart').getContext('2d');
const roomChart = new Chart(roomCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_map('ucfirst', $room_statuses)); ?>,
        datasets: [{
            label: 'Number of Rooms',
            data: <?= json_encode($room_counts); ?>,
            backgroundColor: [
                '#28a745',
                '#ffc107',
                '#dc3545'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            title: {
                display: true,
                text: 'Room Status Overview'
            }
        }
    }
});

// Booking Status Bar Chart
const bookingCtx = document.getElementById('bookingChart').getContext('2d');
const bookingChart = new Chart(bookingCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_map('ucfirst', $booking_statuses)); ?>,
        datasets: [{
            label: 'Number of Bookings',
            data: <?= json_encode($booking_counts); ?>,
            backgroundColor: [
                '#ffc107',
                '#28a745',
                '#dc3545'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            title: {
                display: true,
                text: 'Booking Status Overview'
            }
        }
    }
});

// Monthly Bookings Line Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($monthly_labels); ?>,
        datasets: [{
            label: 'Bookings',
            data: <?= json_encode($monthly_data); ?>,
            borderColor: '#343a40',
            backgroundColor: 'rgba(52, 58, 64, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            title: {
                display: true,
                text: 'Bookings Trend (Last 6 Months)'
            }
        }
    }
});

// NEW CHARTS
// Revenue by Room Type Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($revenue_labels); ?>,
        datasets: [{
            label: 'Revenue (₱)',
            data: <?= json_encode($revenue_data); ?>,
            backgroundColor: '#17a2b8',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            title: {
                display: true,
                text: 'Revenue by Room Type'
            }
        }
    }
});

// Occupancy Rate Chart
const occupancyCtx = document.getElementById('occupancyChart').getContext('2d');
const occupancyChart = new Chart(occupancyCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($occupancy_labels); ?>,
        datasets: [{
            label: 'Occupancy Rate (%)',
            data: <?= json_encode($occupancy_data); ?>,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        },
        plugins: {
            title: {
                display: true,
                text: 'Monthly Occupancy Rate'
            }
        }
    }
});

// Booking Sources Chart
const sourcesCtx = document.getElementById('sourcesChart').getContext('2d');
const sourcesChart = new Chart(sourcesCtx, {
    type: 'pie',
    data: {
        labels: <?= json_encode($sources_labels); ?>,
        datasets: [{
            data: <?= json_encode($sources_data); ?>,
            backgroundColor: [
                '#6f42c1',
                '#fd7e14',
                '#20c997'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            },
            title: {
                display: true,
                text: 'Booking Sources (Last 6 Months)'
            }
        }
    }
});
</script>

<?php include("../includes/footer.php"); ?>
</body>
</html>