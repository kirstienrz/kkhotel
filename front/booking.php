<?php
include("includes/config.php");

// Require login
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}

// Handle booking form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $room_id   = $_POST['room_id'];
    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests    = $_POST['guests'];
    $user_id   = $_SESSION['user']['id'];

    // Fetch room price
    $stmtRoom = $conn->prepare("SELECT price FROM rooms WHERE id = ?");
    $stmtRoom->bind_param("i", $room_id);
    $stmtRoom->execute();
    $resultRoom = $stmtRoom->get_result();
    $room = $resultRoom->fetch_assoc();
    $price_per_night = $room['price'];

    // Calculate number of nights
    $days = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
    if ($days < 1) {
        echo "<script>alert('Check-out date must be after check-in date.'); window.history.back();</script>";
        exit();
    }

    $total_price = $price_per_night * $days;

    // Redirect to payment page with booking details
    $_SESSION['booking'] = [
        "room_id"     => $room_id,
        "check_in"    => $check_in,
        "check_out"   => $check_out,
        "guests"      => $guests,
        "total_price" => $total_price
    ];

    header("Location: payment.php");
    exit();
}

// Fetch available rooms with more details
$result = $conn->query("SELECT * FROM rooms WHERE status='available'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Room - KK Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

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
            line-height: 1.6;
        }

        .booking-header {
            background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .booking-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2340&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        }

        .booking-header-content {
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .booking-card {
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

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
        }

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .room-option {
            padding: 0;
            margin: 1rem 0;
            background: white;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid transparent;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .room-option:hover {
            border-color: var(--primary-gold);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }

        .room-option.selected {
            border-color: var(--primary-gold);
            background: var(--light-gold);
        }

        .room-image-container {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .room-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .room-option:hover .room-image {
            transform: scale(1.1);
        }

        .room-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-gold);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .room-content {
            padding: 1.5rem;
        }

        .room-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .room-info h6 {
            color: var(--dark-navy);
            margin-bottom: 0.5rem;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .room-amenities {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin: 1rem 0;
        }

        .amenity-tag {
            background: var(--light-gold);
            color: var(--text-dark);
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .amenity-tag i {
            color: var(--primary-gold);
        }

        .room-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-gold);
            font-family: 'Playfair Display', serif;
            text-align: right;
        }

        .room-price small {
            font-size: 0.9rem;
            color: #666;
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            display: block;
        }

        .room-description {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 1rem 0;
        }

        .room-details-full {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
        }

        .room-details-full.show {
            max-height: 500px;
        }

        .read-more-btn {
            background: none;
            border: none;
            color: var(--primary-gold);
            font-weight: 600;
            padding: 0.5rem 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .read-more-btn:hover {
            gap: 0.8rem;
        }

        .read-more-btn i {
            transition: transform 0.3s ease;
        }

        .read-more-btn.active i {
            transform: rotate(180deg);
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 1rem 0;
        }

        .features-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
        }

        .features-list li i {
            color: var(--primary-gold);
        }

        .btn-book {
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

        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
            background: linear-gradient(135deg, #B8860B, var(--primary-gold));
            color: white;
        }

        .booking-summary {
            background: var(--light-gold);
            border-radius: 15px;
            padding: 1.5rem;
            margin-top: 2rem;
            border: 2px solid var(--primary-gold);
        }

        .summary-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark-navy);
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }

        .summary-item:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--dark-navy);
        }

        .calendar-container {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin-top: 3rem;
        }

        .fc-theme-standard .fc-toolbar {
            background: var(--light-gold);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .fc-button-primary {
            background: var(--primary-gold) !important;
            border-color: var(--primary-gold) !important;
        }

        .fc-button-primary:hover {
            background: #B8860B !important;
            border-color: #B8860B !important;
        }

        .fc-event {
            background: var(--primary-gold) !important;
            border-color: var(--primary-gold) !important;
        }

        .guest-selector {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .guest-btn {
            padding: 0.75rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 500;
        }

        .guest-btn:hover,
        .guest-btn.active {
            border-color: var(--primary-gold);
            background: var(--light-gold);
            color: var(--primary-gold);
        }

        .date-picker-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .booking-card {
                padding: 1.5rem;
            }
            
            .date-picker-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .room-header {
                flex-direction: column;
            }
            
            .room-price {
                text-align: left;
                margin-top: 0.5rem;
            }
        }

        .member-badge {
            background: var(--primary-gold);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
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

        .step.active {
            color: var(--primary-gold);
        }

        .step.completed {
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

        .step.active .step-number {
            background: var(--primary-gold);
            color: white;
        }

        .step.completed .step-number {
            background: var(--primary-gold);
            color: white;
        }
    </style>
</head>
<body>

    <!-- Booking Header -->
    <div class="booking-header">
        <div class="booking-header-content">
            <div class="container text-center">
                <h1 class="page-title">Reserve Your Perfect Stay</h1>
                <p class="lead">Choose from our luxury accommodations and create unforgettable memories</p>
                <div class="member-badge">
                    <i class="bi bi-star-fill"></i>
                    Welcome <?php echo htmlspecialchars($_SESSION['user']['name']); ?> - Premium Member
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step active">
                <div class="step-number">1</div>
                <span>Select Room</span>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <span>Choose Dates</span>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <span>Guest Details</span>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <span>Payment</span>
            </div>
        </div>

        <div class="row">
            <!-- Booking Form -->
            <div class="col-lg-8">
                <div class="booking-card">
                    <h3 class="card-title">
                        <i class="bi bi-house-door"></i>
                        Select Your Room
                    </h3>

                    <form method="POST" id="bookingForm">
                        <!-- Room Selection -->
                        <div class="mb-4">
                            <div id="roomSelection">
                                <?php 
                                // Fallback images if no database image exists
                                $roomImages = [
                                    'Standard' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800',
                                    'Deluxe' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800',
                                    'Suite' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=800',
                                    'Presidential' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800'
                                ];
                                
                                while ($room = $result->fetch_assoc()): 
                                    $roomType = $room['type'];
                                    
                                    // Use database image if exists, otherwise use fallback
                                    if (!empty($room['image_url']) && file_exists($room['image_url'])) {
                                        $roomImage = $room['image_url'];
                                    } else {
                                        $roomImage = $roomImages[$roomType] ?? 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800';
                                    }
                                ?>
                                    <div class="room-option" data-room-id="<?= $room['id']; ?>" data-price="<?= $room['price']; ?>">
                                        <div class="room-image-container">
                                            <img src="<?= $roomImage ?>" alt="<?= htmlspecialchars($roomType) ?> Room" class="room-image" onerror="this.src='https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800'">
                                            <span class="room-badge"><?= htmlspecialchars($roomType) ?></span>
                                        </div>
                                        <div class="room-content">
                                            <div class="room-header">
                                                <div class="room-info">
                                                    <h6><?= htmlspecialchars($room['room_number']) ?> - <?= htmlspecialchars($roomType) ?> Room</h6>
                                                    <div class="room-description">
                                                        <?php
                                                        $descriptions = [
                                                            'Standard' => 'Comfortable and cozy room perfect for solo travelers or couples.',
                                                            'Deluxe' => 'Spacious room with modern amenities and stunning views.',
                                                            'Suite' => 'Luxurious suite with separate living area and premium facilities.',
                                                            'Presidential' => 'Ultimate luxury with exclusive services and breathtaking views.'
                                                        ];
                                                        echo $descriptions[$roomType] ?? 'Experience comfort and luxury in this beautiful room.';
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="room-price">
                                                    ₱<?= number_format($room['price']) ?>
                                                    <small>/night</small>
                                                </div>
                                            </div>
                                            
                                            <div class="room-amenities">
                                                <span class="amenity-tag">
                                                    <i class="bi bi-people"></i> 2-4 Guests
                                                </span>
                                                <span class="amenity-tag">
                                                    <i class="bi bi-wifi"></i> Free WiFi
                                                </span>
                                                <span class="amenity-tag">
                                                    <i class="bi bi-tv"></i> Smart TV
                                                </span>
                                                <span class="amenity-tag">
                                                    <i class="bi bi-snow"></i> A/C
                                                </span>
                                            </div>

                                            <div class="room-details-full" id="details-<?= $room['id']; ?>">
                                                <hr style="margin: 1rem 0; border-color: var(--light-gold);">
                                                <ul class="features-list">
                                                    <li><i class="bi bi-check-circle-fill"></i> King-size bed with premium linens</li>
                                                    <li><i class="bi bi-check-circle-fill"></i> Private bathroom with rain shower</li>
                                                    <li><i class="bi bi-check-circle-fill"></i> Mini bar and coffee maker</li>
                                                    <li><i class="bi bi-check-circle-fill"></i> Work desk and seating area</li>
                                                    <li><i class="bi bi-check-circle-fill"></i> In-room safe and iron</li>
                                                    <li><i class="bi bi-check-circle-fill"></i> 24/7 room service</li>
                                                    <?php if ($roomType === 'Suite' || $roomType === 'Presidential'): ?>
                                                    <li><i class="bi bi-check-circle-fill"></i> Separate living room</li>
                                                    <li><i class="bi bi-check-circle-fill"></i> Jacuzzi bathtub</li>
                                                    <?php endif; ?>
                                                    <?php if ($roomType === 'Presidential'): ?>
                                                    <li><i class="bi bi-check-circle-fill"></i> Private balcony with city view</li>
                                                    <li><i class="bi bi-check-circle-fill"></i> Butler service</li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>

                                            <button type="button" class="read-more-btn" onclick="toggleDetails(<?= $room['id']; ?>)">
                                                <span class="read-more-text">Read More</span>
                                                <i class="bi bi-chevron-down"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            <input type="hidden" name="room_id" id="selectedRoomId" required>
                        </div>

                        <!-- Date Selection -->
                        <h4 class="mb-3 mt-5"><i class="bi bi-calendar-event text-warning me-2"></i>Select Your Dates</h4>
                        <div class="date-picker-row">
                            <div>
                                <label class="form-label">Check-in Date</label>
                                <input type="date" name="check_in" id="checkIn" class="form-control" required>
                            </div>
                            <div>
                                <label class="form-label">Check-out Date</label>
                                <input type="date" name="check_out" id="checkOut" class="form-control" required>
                            </div>
                        </div>

                        <!-- Guest Selection -->
                        <div class="mb-4">
                            <label class="form-label">Number of Guests</label>
                            <div class="guest-selector">
                                <div class="guest-btn" data-guests="1">
                                    <i class="bi bi-person d-block mb-1"></i>
                                    1 Guest
                                </div>
                                <div class="guest-btn" data-guests="2">
                                    <i class="bi bi-people d-block mb-1"></i>
                                    2 Guests
                                </div>
                                <div class="guest-btn" data-guests="3">
                                    <i class="bi bi-people d-block mb-1"></i>
                                    3 Guests
                                </div>
                                <div class="guest-btn" data-guests="4">
                                    <i class="bi bi-people d-block mb-1"></i>
                                    4+ Guests
                                </div>
                            </div>
                            <input type="hidden" name="guests" id="selectedGuests" required>
                        </div>

                        <button type="submit" class="btn-book" id="bookButton" disabled>
                            <i class="bi bi-credit-card me-2"></i>Proceed to Payment
                        </button>
                    </form>
                </div>
            </div>

            <!-- Booking Summary -->
            <div class="col-lg-4">
                <div class="booking-card">
                    <h3 class="card-title">
                        <i class="bi bi-receipt"></i>
                        Booking Summary
                    </h3>

                    <div id="summaryContent">
                        <p class="text-center text-muted">Please select your room and dates to see pricing</p>
                    </div>
                </div>

                <!-- Member Benefits -->
                <div class="booking-card">
                    <h4 class="card-title">
                        <i class="bi bi-award"></i>
                        Your Benefits
                    </h4>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 px-0">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            15% Member Discount Applied
                        </div>
                        <div class="list-group-item border-0 px-0">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Free Room Upgrade (if available)
                        </div>
                        <div class="list-group-item border-0 px-0">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Complimentary Breakfast
                        </div>
                        <div class="list-group-item border-0 px-0">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Late Checkout Until 2 PM
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar -->
        <div class="calendar-container">
            <h3 class="card-title text-center mb-4">
                <i class="bi bi-calendar3"></i>
                Availability Calendar
            </h3>
            <div id="calendar"></div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let selectedRoom = null;
        let selectedPrice = 0;
        let selectedGuests = null;

        // Set minimum date to today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('checkIn').setAttribute('min', today);
            document.getElementById('checkOut').setAttribute('min', today);
            
            // Initialize calendar
            initializeCalendar();
        });

        // Toggle room details
        function toggleDetails(roomId) {
            const details = document.getElementById(`details-${roomId}`);
            const button = details.previousElementSibling;
            const icon = button.querySelector('i');
            const text = button.querySelector('.read-more-text');
            
            if (details.classList.contains('show')) {
                details.classList.remove('show');
                text.textContent = 'Read More';
                button.classList.remove('active');
            } else {
                // Close all other details
                document.querySelectorAll('.room-details-full').forEach(d => {
                    d.classList.remove('show');
                });
                document.querySelectorAll('.read-more-btn').forEach(b => {
                    b.classList.remove('active');
                    b.querySelector('.read-more-text').textContent = 'Read More';
                });
                
                // Open this detail
                details.classList.add('show');
                text.textContent = 'Read Less';
                button.classList.add('active');
            }
        }

        // Room selection
        document.querySelectorAll('.room-option').forEach(option => {
            option.addEventListener('click', function(e) {
                // Don't select if clicking on read more button
                if (e.target.closest('.read-more-btn')) {
                    return;
                }
                
                // Remove previous selection
                document.querySelectorAll('.room-option').forEach(opt => opt.classList.remove('selected'));
                
                // Add selection to clicked room
                this.classList.add('selected');
                selectedRoom = this.dataset.roomId;
                selectedPrice = parseFloat(this.dataset.price);
                
                document.getElementById('selectedRoomId').value = selectedRoom;
                updateSummary();
                checkFormCompletion();
            });
        });

        // Guest selection
        document.querySelectorAll('.guest-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.guest-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                selectedGuests = this.dataset.guests;
                document.getElementById('selectedGuests').value = selectedGuests;
                updateSummary();
                checkFormCompletion();
            });
        });

        // Date change handlers
        document.getElementById('checkIn').addEventListener('change', function() {
            const checkinDate = new Date(this.value);
            checkinDate.setDate(checkinDate.getDate() + 1);
            document.getElementById('checkOut').setAttribute('min', checkinDate.toISOString().split('T')[0]);
            updateSummary();
            checkFormCompletion();
        });

        document.getElementById('checkOut').addEventListener('change', function() {
            updateSummary();
            checkFormCompletion();
        });

        function updateSummary() {
            const checkIn = document.getElementById('checkIn').value;
            const checkOut = document.getElementById('checkOut').value;
            const summaryContent = document.getElementById('summaryContent');
            
            if (selectedRoom && checkIn && checkOut && selectedGuests) {
                const days = Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24));
                if (days > 0) {
                    const subtotal = selectedPrice * days;
                    const discount = subtotal * 0.15; // 15% member discount
                    const total = subtotal - discount;
                    
                    summaryContent.innerHTML = `
                        <div class="booking-summary">
                            <h5 class="summary-title">Booking Details</h5>
                            <div class="summary-item">
                                <span>Check-in:</span>
                                <span>${new Date(checkIn).toLocaleDateString()}</span>
                            </div>
                            <div class="summary-item">
                                <span>Check-out:</span>
                                <span>${new Date(checkOut).toLocaleDateString()}</span>
                            </div>
                            <div class="summary-item">
                                <span>Nights:</span>
                                <span>${days} night${days > 1 ? 's' : ''}</span>
                            </div>
                            <div class="summary-item">
                                <span>Guests:</span>
                                <span>${selectedGuests}</span>
                            </div>
                            <div class="summary-item">
                                <span>Room Rate:</span>
                                <span>₱${selectedPrice.toLocaleString()}/night</span>
                            </div>
                            <div class="summary-item">
                                <span>Subtotal:</span>
                                <span>₱${subtotal.toLocaleString()}</span>
                            </div>
                            <div class="summary-item">
                                <span>Member Discount (15%):</span>
                                <span class="text-success">-₱${discount.toLocaleString()}</span>
                            </div>
                            <div class="summary-item">
                                <span><strong>Total Amount:</strong></span>
                                <span><strong>₱${total.toLocaleString()}</strong></span>
                            </div>
                        </div>
                    `;
                }
            }
        }

        function checkFormCompletion() {
            const checkIn = document.getElementById('checkIn').value;
            const checkOut = document.getElementById('checkOut').value;
            const bookButton = document.getElementById('bookButton');
            
            if (selectedRoom && checkIn && checkOut && selectedGuests) {
                bookButton.disabled = false;
                bookButton.innerHTML = '<i class="bi bi-credit-card me-2"></i>Proceed to Payment';
            } else {
                bookButton.disabled = true;
                bookButton.innerHTML = '<i class="bi bi-info-circle me-2"></i>Please Complete All Fields';
            }
        }

        function initializeCalendar() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: 'fetch_bookings.php',
                eventColor: '#D4AF37',
                eventTextColor: '#fff',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek'
                },
                height: 'auto',
                eventDidMount: function(info) {
                    info.el.style.borderRadius = '8px';
                }
            });
            calendar.render();
        }
    </script>
</body>
</html>