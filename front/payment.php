<?php
include("includes/config.php");

// Require login
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}

// Check if booking session exists
if (!isset($_SESSION['booking'])) {
    echo "<script>alert('No booking found. Please book a room first.'); window.location='booking.php';</script>";
    exit();
}

$booking = $_SESSION['booking'];
$user_id = $_SESSION['user']['id'];

// Fetch room details
$stmt = $conn->prepare("SELECT room_number, type, price FROM rooms WHERE id = ?");
$stmt->bind_param("i", $booking['room_id']);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

// Calculate nights and apply member discount
$nights = (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24);
$subtotal = $room['price'] * $nights;
$memberDiscount = $subtotal * 0.15; // 15% member discount
$finalTotal = $subtotal - $memberDiscount;

// Handle payment submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $payment_method = $_POST['payment_method'];

    // Save booking into DB
    $stmt = $conn->prepare("INSERT INTO bookings 
        (user_id, room_id, check_in, check_out, guests, total_price, status, payment_method) 
        VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
    $stmt->bind_param(
        "iissids",
        $user_id,
        $booking['room_id'],
        $booking['check_in'],
        $booking['check_out'],
        $booking['guests'],
        $finalTotal, // Use discounted total
        $payment_method
    );

    if ($stmt->execute()) {
        unset($_SESSION['booking']); // clear booking session

        // Redirect to My Bookings with popup using JS after page loads
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Booking Confirmed!',
                text: 'Your booking has been successfully placed. Payment method: $payment_method',
                icon: 'success',
                confirmButtonText: 'Go to My Bookings',
                confirmButtonColor: '#D4AF37'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'my_bookings.php';
                }
            });
        });
        </script>
        ";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment - KK Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 for popup -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-gold: #D4AF37;
            --dark-navy: #1a2332;
            --soft-gray: #f8f9fa;
            --text-dark: #2c3e50;
            --light-gold: rgba(212, 175, 55, 0.1);
            --success-green: #28a745;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--soft-gray) 0%, #e9ecef 100%);
            color: var(--text-dark);
            line-height: 1.6;
        }

        .payment-header {
            background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .payment-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2340&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        }

        .payment-header-content {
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

        .security-badge {
            background: var(--success-green);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .payment-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: none;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark-navy);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
        }

        .card-title i {
            color: var(--primary-gold);
            font-size: 1.8rem;
        }

        .summary-section {
            background: var(--light-gold);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 2px solid var(--primary-gold);
        }

        .summary-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark-navy);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }

        .summary-item:last-child {
            border-bottom: 2px solid var(--primary-gold);
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--dark-navy);
        }

        .room-details {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
        }

        .payment-methods {
            display: grid;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .payment-option {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .payment-option:hover {
            border-color: var(--primary-gold);
            background: var(--light-gold);
        }

        .payment-option.selected {
            border-color: var(--primary-gold);
            background: var(--light-gold);
        }

        .payment-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .payment-info h6 {
            margin-bottom: 0.25rem;
            font-weight: 600;
            color: var(--dark-navy);
        }

        .payment-info small {
            color: #666;
        }

        .btn-confirm {
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 100%;
        }

        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
            background: linear-gradient(135deg, #B8860B, var(--primary-gold));
            color: white;
        }

        .btn-confirm:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .security-features {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .security-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .security-item:last-child {
            margin-bottom: 0;
        }

        .security-item i {
            color: var(--success-green);
            font-size: 1.2rem;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
            padding: 0 2rem;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #999;
            font-weight: 500;
        }

        .step.completed {
            color: var(--success-green);
        }

        .step.active {
            color: var(--primary-gold);
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .step.completed .step-number {
            background: var(--success-green);
            color: white;
        }

        .step.active .step-number {
            background: var(--primary-gold);
            color: white;
        }

        .member-perks {
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .member-perks h6 {
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .perk-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .perk-item:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .payment-card {
                padding: 1.5rem;
            }
            
            .step-indicator {
                padding: 0;
                flex-wrap: wrap;
                gap: 1rem;
            }
        }

        .total-highlight {
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            color: white;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
        }

        .savings-badge {
            background: var(--success-green);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- <?php include("includes/header.php"); ?> -->

    <!-- Payment Header -->
    <div class="payment-header">
        <div class="payment-header-content">
            <div class="container text-center">
                <h1 class="page-title">Secure Payment</h1>
                <p class="lead">Complete your luxury booking with confidence</p>
                <div class="security-badge">
                    <i class="bi bi-shield-check"></i>
                    SSL Encrypted & Secure
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step completed">
                <div class="step-number"><i class="bi bi-check"></i></div>
                <span>Room Selected</span>
            </div>
            <div class="step completed">
                <div class="step-number"><i class="bi bi-check"></i></div>
                <span>Dates Chosen</span>
            </div>
            <div class="step completed">
                <div class="step-number"><i class="bi bi-check"></i></div>
                <span>Guest Details</span>
            </div>
            <div class="step active">
                <div class="step-number">4</div>
                <span>Payment</span>
            </div>
        </div>

        <div class="row">
            <!-- Payment Form -->
            <div class="col-lg-8">
                <div class="payment-card">
                    <h3 class="card-title">
                        <i class="bi bi-credit-card"></i>
                        Payment Method
                    </h3>

                    <form method="POST" id="paymentForm">
                        <div class="payment-methods">
                            <div class="payment-option" data-method="cash">
                                <div class="payment-icon">
                                    <i class="bi bi-cash-coin"></i>
                                </div>
                                <div class="payment-info">
                                    <h6>Pay at Hotel</h6>
                                    <small>Pay when you arrive at the hotel. Cash or card accepted at front desk.</small>
                                </div>
                            </div>

                            <!-- <div class="payment-option" data-method="card">
                                <div class="payment-icon">
                                    <i class="bi bi-credit-card-2-front"></i>
                                </div>
                                <div class="payment-info">
                                    <h6>Credit/Debit Card</h6>
                                    <small>Secure payment with Visa, MasterCard, or American Express. (Coming Soon)</small>
                                </div>
                            </div>

                            <div class="payment-option" data-method="paypal">
                                <div class="payment-icon">
                                    <i class="bi bi-paypal"></i>
                                </div>
                                <div class="payment-info">
                                    <h6>PayPal</h6>
                                    <small>Pay securely with your PayPal account. (Coming Soon)</small>
                                </div>
                            </div>

                            <div class="payment-option" data-method="gcash">
                                <div class="payment-icon">
                                    <i class="bi bi-phone"></i>
                                </div>
                                <div class="payment-info">
                                    <h6>GCash / Maya</h6>
                                    <small>Pay using your mobile wallet. (Coming Soon)</small>
                                </div>
                            </div> -->
                        </div>

                        <input type="hidden" name="payment_method" id="selectedPaymentMethod" required>

                        <div class="security-features">
                            <h6 class="mb-3"><i class="bi bi-shield-lock me-2"></i>Your Security is Our Priority</h6>
                            <div class="security-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>256-bit SSL encryption protects your data</span>
                            </div>
                            <div class="security-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>PCI DSS compliant payment processing</span>
                            </div>
                            <div class="security-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>No payment information stored on our servers</span>
                            </div>
                            <div class="security-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Fraud protection and secure transactions</span>
                            </div>
                        </div>

                        <button type="submit" class="btn-confirm" id="confirmBtn" disabled>
                            <i class="bi bi-lock me-2"></i>Confirm Booking & Payment
                        </button>
                    </form>
                </div>
            </div>

            <!-- Booking Summary -->
            <div class="col-lg-4">
                <div class="payment-card">
                    <h3 class="card-title">
                        <i class="bi bi-receipt"></i>
                        Booking Summary
                    </h3>

                    <div class="room-details">
                        <h6 class="text-primary mb-2">
                            <i class="bi bi-house-door me-2"></i>
                            Room <?= htmlspecialchars($room['room_number']) ?>
                        </h6>
                        <p class="mb-1"><strong><?= htmlspecialchars($room['type']) ?></strong></p>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= date('M j, Y', strtotime($booking['check_in'])) ?> - 
                            <?= date('M j, Y', strtotime($booking['check_out'])) ?>
                        </small>
                    </div>

                    <div class="summary-section">
                        <h5 class="summary-title">
                            <i class="bi bi-calculator"></i>
                            Price Breakdown
                        </h5>
                        
                        <div class="summary-item">
                            <span>Room Rate (<?= $nights ?> night<?= $nights > 1 ? 's' : '' ?>)</span>
                            <span>₱<?= number_format($subtotal) ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Member Discount (15%)</span>
                            <span class="text-success">-₱<?= number_format($memberDiscount) ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Guests</span>
                            <span><?= htmlspecialchars($booking['guests']) ?> guest<?= $booking['guests'] > 1 ? 's' : '' ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span><strong>Total Amount</strong></span>
                            <span><strong>₱<?= number_format($finalTotal) ?></strong></span>
                        </div>
                    </div>

                    <div class="total-highlight">
                        <div class="total-amount">₱<?= number_format($finalTotal) ?></div>
                        <div>Final Amount</div>
                        <span class="savings-badge">
                            <i class="bi bi-piggy-bank me-1"></i>
                            You Save ₱<?= number_format($memberDiscount) ?>
                        </span>
                    </div>

                    <div class="member-perks">
                        <h6><i class="bi bi-award me-2"></i>Included Benefits</h6>
                        <div class="perk-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Complimentary Breakfast</span>
                        </div>
                        <div class="perk-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Free WiFi & Room Upgrade</span>
                        </div>
                        <div class="perk-item">
                            <i class="bi bi-check-circle"></i>
                            <span>Late Checkout Until 2 PM</span>
                        </div>
                        <div class="perk-item">
                            <i class="bi bi-check-circle"></i>
                            <span>24/7 Concierge Service</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Payment method selection
        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function() {
                // Remove previous selection
                document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
                
                // Add selection to clicked option
                this.classList.add('selected');
                
                // Get payment method
                const method = this.dataset.method;
                const methodText = this.querySelector('h6').textContent;
                
                // Update hidden input
                document.getElementById('selectedPaymentMethod').value = methodText;
                
                // Enable confirm button
                const confirmBtn = document.getElementById('confirmBtn');
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = `<i class="bi bi-lock me-2"></i>Confirm Booking - ${methodText}`;
                
                // Show different states based on method
                if (method === 'cash') {
                    confirmBtn.style.background = 'linear-gradient(135deg, var(--primary-gold), #B8860B)';
                } else {
                    confirmBtn.style.background = '#6c757d';
                    confirmBtn.innerHTML = `<i class="bi bi-info-circle me-2"></i>Coming Soon - ${methodText}`;
                    confirmBtn.disabled = true;
                }
            });
        });

        // Form submission
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const selectedMethod = document.getElementById('selectedPaymentMethod').value;
            
            if (!selectedMethod) {
                e.preventDefault();
                Swal.fire({
                    title: 'Payment Method Required',
                    text: 'Please select a payment method to continue.',
                    icon: 'warning',
                    confirmButtonColor: '#D4AF37'
                });
                return;
            }
            
            // Show processing for cash payment
            if (selectedMethod === 'Pay at Hotel') {
                Swal.fire({
                    title: 'Processing Booking...',
                    text: 'Please wait while we confirm your reservation.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            }
        });

        // Auto-select cash payment as default
        document.addEventListener('DOMContentLoaded', function() {
            const cashOption = document.querySelector('[data-method="cash"]');
            if (cashOption) {
                cashOption.click();
            }
        });
    </script>
</body>
</html>