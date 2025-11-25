<?php  
session_start();

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit();
}

$user = $_SESSION['user'];
$memberSince = ""; // You can fetch this from database
$totalBookings = 0; // You can fetch from bookings table
$loyaltyPoints = 0; // You can calculate from bookings
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-gold: #D4AF37;
        --dark-navy: #1a2332;
        --soft-gray: #f8f9fa;
        --text-dark: #2c3e50;
        --light-gold: rgba(212, 175, 55, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, var(--soft-gray) 0%, #e9ecef 100%);
        color: var(--text-dark);
        min-height: 100vh;
    }

    .profile-header {
        background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
        color: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: var(--primary-gold);
        border-radius: 50%;
        opacity: 0.1;
        transform: translate(50%, -50%);
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        background: var(--primary-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin-bottom: 1rem;
    }

    .profile-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .member-badge {
        background: var(--primary-gold);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .dashboard-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: none;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        color: var(--dark-navy);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .card-title i {
        color: var(--primary-gold);
        font-size: 1.5rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--light-gold);
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        border-color: var(--primary-gold);
        transform: translateY(-2px);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-gold);
        font-family: 'Playfair Display', serif;
        display: block;
    }

    .stat-label {
        color: var(--text-dark);
        font-weight: 500;
        margin-top: 0.5rem;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary-gold), #B8860B);
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
        background: linear-gradient(135deg, #B8860B, var(--primary-gold));
        color: white;
        text-decoration: none;
    }

    .btn-outline-custom {
        border: 2px solid var(--primary-gold);
        color: var(--primary-gold);
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
    }

    .btn-outline-custom:hover {
        background: var(--primary-gold);
        color: white;
        text-decoration: none;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }

    .action-item {
        display: flex;
        align-items: center;
        padding: 1rem;
        background: var(--soft-gray);
        border-radius: 12px;
        text-decoration: none;
        color: var(--text-dark);
        transition: all 0.3s ease;
    }

    .action-item:hover {
        background: var(--light-gold);
        color: var(--text-dark);
        text-decoration: none;
        transform: translateX(5px);
    }

    .action-icon {
        width: 50px;
        height: 50px;
        background: var(--primary-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 1rem;
        font-size: 1.2rem;
    }

    .benefit-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #eee;
    }

    .benefit-item:last-child {
        border-bottom: none;
    }

    .benefit-icon {
        width: 40px;
        height: 40px;
        background: var(--light-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-gold);
        margin-right: 1rem;
    }

    .logout-btn {
        color: #dc3545;
        border: 2px solid #dc3545;
        background: white;
    }

    .logout-btn:hover {
        background: #dc3545;
        color: white;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }
        
        .quick-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container py-5">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <h1 class="profile-title">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p class="mb-3 opacity-75">Member since <?php echo $memberSince; ?> • Last login: Today</p>
                <div class="member-badge">
                    <i class="bi bi-star-fill"></i>
                    <?php echo ucfirst($user['role']); ?> Member
                </div>
            </div>
            <div class="col-md-4 text-end">
                <a href="auth/logout.php" class="btn btn-outline-custom logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <!-- <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number"><?php echo $totalBookings; ?></span>
            <div class="stat-label">Total Bookings</div>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?php echo $loyaltyPoints; ?></span>
            <div class="stat-label">Loyalty Points</div>
        </div>
        <div class="stat-card">
            <span class="stat-number">Gold</span>
            <div class="stat-label">Member Status</div>
        </div>
        <div class="stat-card">
            <span class="stat-number">15%</span>
            <div class="stat-label">Next Discount</div>
        </div>
    </div> -->

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-lg-8">
            <div class="dashboard-card">
                <h3 class="card-title">
                    <i class="bi bi-lightning-charge"></i>
                    Quick Actions
                </h3>
                
                <div class="d-flex gap-3 mb-4 flex-wrap">
                    <a href="booking.php" class="btn-primary-custom">
                        <i class="bi bi-calendar-plus"></i>
                        Book a Room
                    </a>
                    <a href="my_bookings.php" class="btn-outline-custom">
                        <i class="bi bi-list-ul"></i>
                        My Bookings
                    </a>
                </div>

                <div class="quick-actions">
                    <a href="booking.php" class="action-item">
                        <div class="action-icon">
                            <i class="bi bi-house"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Make a Reservation</h6>
                            <small class="text-muted">Book your next stay with us</small>
                        </div>
                    </a>
                    
                    <a href="dining.php" class="action-item">
                        <div class="action-icon">
                            <i class="bi bi-cup-straw"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Restaurant Booking</h6>
                            <small class="text-muted">Reserve a table at our restaurant</small>
                        </div>
                    </a>
                    
                    <a href="spa.php" class="action-item">
                        <div class="action-icon">
                            <i class="bi bi-flower1"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Spa Services</h6>
                            <small class="text-muted">Book wellness treatments</small>
                        </div>
                    </a>
                    
                    <a href="concierge.php" class="action-item">
                        <div class="action-icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Concierge</h6>
                            <small class="text-muted">Request assistance</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Member Benefits -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <h3 class="card-title">
                    <i class="bi bi-award"></i>
                    Your Benefits
                </h3>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="bi bi-percent"></i>
                    </div>
                    <div>
                        <h6 class="mb-1">Member Discounts</h6>
                        <small class="text-muted">Save up to 25% on rooms</small>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                    <div>
                        <h6 class="mb-1">Free Upgrades</h6>
                        <small class="text-muted">Subject to availability</small>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="bi bi-wifi"></i>
                    </div>
                    <div>
                        <h6 class="mb-1">Premium WiFi</h6>
                        <small class="text-muted">High-speed internet access</small>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div>
                        <h6 class="mb-1">24/7 Support</h6>
                        <small class="text-muted">Dedicated member support</small>
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            <div class="dashboard-card">
                <h3 class="card-title">
                    <i class="bi bi-person-circle"></i>
                    Account Details
                </h3>

                <div class="mb-3">
                    <label class="text-muted small">Email Address</label>
                    <div class="fw-medium"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Member ID</label>
                    <div class="fw-medium">KK<?php echo str_pad($user['id'], 6, '0', STR_PAD_LEFT); ?></div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Account Type</label>
                    <div class="fw-medium"><?php echo ucfirst($user['role']); ?> Account</div>
                </div>

                <a href="profile-edit.php" class="btn-outline-custom w-100">
                    <i class="bi bi-pencil"></i>
                    Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>