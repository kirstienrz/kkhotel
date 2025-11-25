<?php 
include("../includes/config.php"); 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = "user"; // default role

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error_message = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            die("SQL Error: " . $conn->error);
        }

        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if ($stmt->execute()) {
            $_SESSION['user'] = [
                "id"    => $conn->insert_id,
                "name"  => $name,
                "email" => $email,
                "role"  => $role
            ];
            header("Location: ../profile.php");
            exit();
        } else {
            $error_message = "Registration failed. Please try again.";
        }
    }
}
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
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        color: var(--text-dark);
    }

    .register-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        overflow: hidden;
        max-width: 900px;
        margin: auto;
    }

    .register-left {
        background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 600px;
        position: relative;
    }

    .register-left::before {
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

    .register-left-content {
        position: relative;
        z-index: 1;
    }

    .register-right {
        padding: 3rem;
        background: white;
    }

    .brand-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--primary-gold);
    }

    .brand-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 2rem;
    }

    .feature-list {
        list-style: none;
        padding: 0;
    }

    .feature-list li {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .feature-list li i {
        color: var(--primary-gold);
        margin-right: 0.75rem;
        font-size: 1.1rem;
    }

    .form-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: var(--dark-navy);
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .form-subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 2rem;
    }

    .form-floating {
        margin-bottom: 1.5rem;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem 1rem 1rem 3rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        height: auto;
    }

    .form-control:focus {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
    }

    .input-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        z-index: 10;
    }

    .btn-register {
        background: linear-gradient(135deg, var(--primary-gold), #B8860B);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        width: 100%;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1.5rem;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
        background: linear-gradient(135deg, #B8860B, var(--primary-gold));
        color: white;
    }

    .alert {
        border-radius: 12px;
        border: none;
        margin-bottom: 1.5rem;
    }

    .alert-danger {
        background: linear-gradient(135deg, #ff6b6b, #ee5a52);
        color: white;
    }

    .login-link {
        text-align: center;
        margin-top: 1rem;
    }

    .login-link a {
        color: var(--primary-gold);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .login-link a:hover {
        color: var(--dark-navy);
        text-decoration: underline;
    }

    .divider {
        display: flex;
        align-items: center;
        margin: 1.5rem 0;
        color: #999;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e9ecef;
    }

    .divider span {
        margin: 0 1rem;
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .register-container {
            margin: 1rem;
        }
        
        .register-left,
        .register-right {
            padding: 2rem;
        }
        
        .brand-title {
            font-size: 2rem;
        }
    }

    .benefits-card {
        background: rgba(255,255,255,0.1);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        backdrop-filter: blur(10px);
    }

    .benefits-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: var(--primary-gold);
    }
</style>

<div class="container-fluid py-5">
    <div class="register-container">
        <div class="row g-0">
            <!-- Left Side - Hotel Branding -->
            <div class="col-lg-5">
                <div class="register-left">
                    <div class="register-left-content">
                        <h1 class="brand-title">KK Hotel</h1>
                        <p class="brand-subtitle">Join our exclusive members community and unlock premium benefits</p>
                        
                        <ul class="feature-list">
                            <li><i class="bi bi-star-fill"></i> Priority room reservations</li>
                            <li><i class="bi bi-gift"></i> Exclusive member discounts</li>
                            <li><i class="bi bi-crown"></i> Complimentary room upgrades</li>
                            <li><i class="bi bi-cup-straw"></i> Welcome drinks & amenities</li>
                            <li><i class="bi bi-calendar-event"></i> Early access to special events</li>
                            <li><i class="bi bi-headset"></i> 24/7 concierge support</li>
                        </ul>

                        <div class="benefits-card">
                            <div class="benefits-title">Member Benefits</div>
                            <p class="mb-0">Get up to 25% off on room rates, complimentary breakfast, and access to our exclusive spa facilities.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Registration Form -->
            <div class="col-lg-7">
                <div class="register-right">
                    <h2 class="form-title">Create Account</h2>
                    <p class="form-subtitle">Start your luxury journey with us today</p>

                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="input-group">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="input-group">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>

                        <div class="input-group">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" name="password" class="form-control" placeholder="Password" required minlength="6">
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" class="text-decoration-none" style="color: var(--primary-gold);">Terms & Conditions</a> and <a href="#" class="text-decoration-none" style="color: var(--primary-gold);">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-register">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </button>
                    </form>

                    <div class="divider">
                        <span>Already a member?</span>
                    </div>

                    <div class="login-link">
                        <a href="login.php">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign in to your account
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

