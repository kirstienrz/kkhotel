<?php
session_start();
include("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // find user by email
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // verify password
        if (password_verify($password, $row['password'])) {
            // ✅ save to session
            $_SESSION['user'] = [
                "id"    => $row['id'],
                "name"  => $row['name'],
                "email" => $row['email'],
                "role"  => $row['role']
            ];

            // redirect by role
            if ($row['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../profile.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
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

    .login-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        overflow: hidden;
        max-width: 900px;
        margin: auto;
    }

    .login-left {
        background: linear-gradient(135deg, var(--dark-navy), #2c3e50);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 600px;
        position: relative;
    }

    .login-left::before {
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

    .login-left-content {
        position: relative;
        z-index: 1;
    }

    .login-right {
        padding: 3rem;
        background: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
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

    .welcome-text {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .feature-highlight {
        background: rgba(255,255,255,0.1);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        backdrop-filter: blur(10px);
    }

    .feature-highlight h4 {
        color: var(--primary-gold);
        margin-bottom: 0.5rem;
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

    .btn-login {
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

    .btn-login:hover {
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

    .forgot-password {
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .forgot-password a {
        color: var(--primary-gold);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .forgot-password a:hover {
        color: var(--dark-navy);
        text-decoration: underline;
    }

    .register-link {
        text-align: center;
        margin-top: 1rem;
    }

    .register-link a {
        color: var(--primary-gold);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .register-link a:hover {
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

    .quick-access {
        background: var(--soft-gray);
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1rem;
    }

    .quick-access h6 {
        color: var(--dark-navy);
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .quick-access p {
        font-size: 0.8rem;
        color: #666;
        margin-bottom: 0;
    }

    @media (max-width: 768px) {
        .login-container {
            margin: 1rem;
        }
        
        .login-left,
        .login-right {
            padding: 2rem;
        }
        
        .brand-title {
            font-size: 2rem;
        }
    }

    .stats-row {
        display: flex;
        justify-content: space-between;
        margin-top: 2rem;
    }

    .stat-item {
        text-align: center;
        flex: 1;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-gold);
        display: block;
    }

    .stat-label {
        font-size: 0.8rem;
        opacity: 0.8;
    }
</style>

<div class="container-fluid py-5">
    <div class="login-container">
        <div class="row g-0">
            <!-- Left Side - Hotel Branding -->
            <div class="col-lg-5">
                <div class="login-left">
                    <div class="login-left-content">
                        <h1 class="brand-title">Welcome Back</h1>
                        <p class="brand-subtitle">Access your exclusive member account at KK Hotel</p>
                        
                        <div class="welcome-text">
                            Continue your luxury journey with us. Access your reservations, member benefits, and personalized services.
                        </div>

                        <div class="stats-row">
                            <div class="stat-item">
                                <span class="stat-number">500+</span>
                                <span class="stat-label">Happy Members</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">24/7</span>
                                <span class="stat-label">Support</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">15+</span>
                                <span class="stat-label">Years Serving</span>
                            </div>
                        </div>

                        <div class="feature-highlight">
                            <h4><i class="bi bi-crown me-2"></i>Member Exclusive</h4>
                            <p class="mb-0">Get instant access to special rates, room upgrades, and priority booking for events and dining.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="col-lg-7">
                <div class="login-right">
                    <h2 class="form-title">Sign In</h2>
                    <p class="form-subtitle">Enter your credentials to access your account</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="input-group">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>

                        <div class="input-group">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="forgot-password">
                            <a href="#"><i class="bi bi-question-circle me-1"></i>Forgot your password?</a>
                        </div>

                        <button type="submit" class="btn btn-login">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="quick-access">
                        <h6><i class="bi bi-lightning me-1"></i>Quick Access</h6>
                        <p>Use your registered email and password to access member benefits, booking history, and exclusive offers.</p>
                    </div>

                    <div class="divider">
                        <span>New to KK Hotel?</span>
                    </div>

                    <div class="register-link">
                        <a href="register.php">
                            <i class="bi bi-person-plus me-2"></i>Create your member account
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

