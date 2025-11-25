<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KK Hotel - Luxury Accommodations in the Heart of the City</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-gold: #D4AF37;
            --dark-navy: #1a2332;
            --soft-gray: #f8f9fa;
            --text-dark: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .hero-section {
            position: relative;
            height: 100vh;
            min-height: 700px;
            background: linear-gradient(135deg, rgba(26, 35, 50, 0.8), rgba(212, 175, 55, 0.3)),
                url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2340&q=80') center/cover;
            display: flex;
            align-items: center;
            color: white;
        }

        .hero-content {
            z-index: 2;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 300;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .booking-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            backdrop-filter: blur(10px);
        }

        .booking-card h4 {
            color: var(--dark-navy);
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-family: 'Playfair Display', serif;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            border: none;
            border-radius: 12px;
            padding: 14px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
            background: linear-gradient(135deg, #B8860B, var(--primary-gold));
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--dark-navy);
            margin-bottom: 1rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--primary-gold);
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }

        .room-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .room-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .room-price {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-gold);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
        }

        .room-content {
            padding: 2rem;
        }

        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin: 1rem 0;
        }

        .testimonial-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--primary-gold), #B8860B);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .cta-section {
            background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2080&q=80') center/cover;
            opacity: 0.1;
            z-index: 0;
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-navy) !important;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-gold) !important;
        }

        .stats-counter {
            background: var(--soft-gray);
        }

        .stat-item {
            text-align: center;
            padding: 2rem 1rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-gold);
            font-family: 'Playfair Display', serif;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .booking-card {
                margin-top: 1rem;
                padding: 1.5rem;
            }
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 1;
        }

        .floating-elements::before,
        .floating-elements::after {
            content: '';
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-elements::before {
            width: 200px;
            height: 200px;
            top: 20%;
            right: 10%;
            animation-delay: 0s;
        }

        .floating-elements::after {
            width: 150px;
            height: 150px;
            bottom: 20%;
            left: 10%;
            animation-delay: 3s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">KK Hotel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#rooms">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link" href="#amenities">Amenities</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Reviews</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="floating-elements"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">Luxury Redefined</h1>
                        <p class="hero-subtitle">Experience unparalleled comfort and world-class hospitality in the
                            heart of the city</p>
                        <div class="d-flex gap-3">
                            <a href="#rooms" class="btn btn-primary btn-lg">Discover More</a>
                            <!-- <button class="btn btn-outline-light btn-lg">Virtual Tour</button> -->
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="booking-card">
                        <h4><i class="bi bi-award me-2"></i>Award-Winning Excellence</h4>
                        <div class="row">
                            <div class="col-6 text-center">
                                <div class="feature-icon mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <h6>5-Star Rating</h6>
                                <p class="text-muted small">Luxury hospitality at its finest</p>
                            </div>
                            <div class="col-6 text-center">
                                <div class="feature-icon mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <h6>Prime Location</h6>
                                <p class="text-muted small">Heart of the business district</p>
                            </div>
                            <div class="col-6 text-center">
                                <div class="feature-icon mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <h6>Expert Staff</h6>
                                <p class="text-muted small">24/7 concierge service</p>
                            </div>
                            <div class="col-6 text-center">
                                <div class="feature-icon mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h6>Trusted Brand</h6>
                                <p class="text-muted small">15+ years of excellence</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-counter py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <p class="mb-0">Happy Guests</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">85</div>
                        <p class="mb-0">Luxury Rooms</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">15</div>
                        <p class="mb-0">Years Experience</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <p class="mb-0">Concierge Service</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms Section -->
    <section id="rooms" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Luxury Suites</h2>
                <p class="text-muted">Choose from our carefully designed accommodations</p>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="room-card">
                        <div class="room-image"
                            style="background-image: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2340&q=80');">
                            <div class="room-price">₱2999/night</div>
                        </div>
                        <div class="room-content">
                            <h4>Deluxe King Room</h4>
                            <p class="text-muted mb-3">Spacious room with city view, king-size bed, and modern amenities
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-light text-dark me-1">2 Guests</span>
                                    <span class="badge bg-light text-dark">City View</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted">Starting from</small><br>
                                    <strong class="text-primary">₱2999/night</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="room-card">
                        <div class="room-image"
                            style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2340&q=80');">
                            <div class="room-price">₱4499/night</div>
                        </div>
                        <div class="room-content">
                            <h4>Executive Suite</h4>
                            <p class="text-muted mb-3">Premium suite with separate living area, premium amenities and
                                concierge service</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-light text-dark me-1">4 Guests</span>
                                    <span class="badge bg-light text-dark">Premium</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted">Starting from</small><br>
                                    <strong class="text-primary">₱4499/night</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="room-card">
                        <div class="room-image"
                            style="background-image: url('https://images.unsplash.com/photo-1591088398332-8a7791972843?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2338&q=80');">
                            <div class="room-price">₱6999/night</div>
                        </div>
                        <div class="room-content">
                            <h4>Presidential Suite</h4>
                            <p class="text-muted mb-3">Ultimate luxury with panoramic views, private terrace, and butler
                                service</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-light text-dark me-1">6 Guests</span>
                                    <span class="badge bg-light text-dark">Luxury</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted">Starting from</small><br>
                                    <strong class="text-primary">₱6999/night</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section id="amenities" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">World-Class Amenities</h2>
                <p class="text-muted">Everything you need for a perfect stay</p>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-wifi"></i>
                        </div>
                        <h5>High-Speed WiFi</h5>
                        <p class="text-muted">Complimentary high-speed internet access throughout the hotel premises</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-cup-straw"></i>
                        </div>
                        <h5>Fine Dining</h5>
                        <p class="text-muted">Award-winning restaurant and rooftop bar with signature cocktails</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-droplet"></i>
                        </div>
                        <h5>Infinity Pool</h5>
                        <p class="text-muted">Rooftop infinity pool with breathtaking panoramic city views</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-flower1"></i>
                        </div>
                        <h5>Spa & Wellness</h5>
                        <p class="text-muted">Full-service spa with massage therapy and wellness treatments</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">What Our Guests Say</h2>
                <p class="text-muted">Read reviews from our satisfied customers</p>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">
                            <i class="bi bi-person"></i>
                        </div>
                        <p class="mb-3">"Exceptional service and beautiful rooms. The staff went above and beyond to
                            make our stay memorable. Highly recommend!"</p>
                        <h6>Sarah Johnson</h6>
                        <div class="text-warning">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">
                            <i class="bi bi-person"></i>
                        </div>
                        <p class="mb-3">"The perfect blend of luxury and comfort. Amazing location, stunning views, and
                            impeccable attention to detail."</p>
                        <h6>Michael Chen</h6>
                        <div class="text-warning">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">
                            <i class="bi bi-person"></i>
                        </div>
                        <p class="mb-3">"Outstanding experience from check-in to check-out. The amenities are
                            world-class and the staff is incredibly professional."</p>
                        <h6>Emily Rodriguez</h6>
                        <div class="text-warning">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section py-5" id="contact">
        <div class="cta-content">
            <div class="container text-center">
                <h2 class="mb-4">Experience Luxury at KK Hotel</h2>
                <p class="lead mb-4">Where exceptional hospitality meets timeless elegance in the heart of the city</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="auth/register.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Sign Up Now
                        </a> 
                    <button class="btn btn-outline-light btn-lg">
                        <i class="bi bi-telephone me-2"></i>Contact Us
                    </button>
                </div>
                <div class="mt-4">
                    <p class="mb-2">Questions? We're here to help!</p>
                    <p><i class="bi bi-telephone me-2"></i>+1 (555) 123-4567 | <i
                            class="bi bi-envelope me-2"></i>info@kkhotel.com</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 KK Hotel. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background opacity on scroll
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(255,255,255,0.98)';
            } else {
                navbar.style.background = 'rgba(255,255,255,0.95)';
            }
        });
    </script>
</body>

</html>