<?php
include("includes/config.php");

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Require login
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}

// Get user ID from session
$user_id = $_SESSION['user']['id'];

// Initialize variables
$name = $email = "";
$errors = [];
$success = "";

// Fetch current user data
$user_result = $conn->query("SELECT * FROM users WHERE id = '$user_id'");
if ($user_result->num_rows == 1) {
    $user = $user_result->fetch_assoc();
    $name = $user['name'];
    $email = $user['email'];
} else {
    die("User not found.");
}

// Handle form submission
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate name and email
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email)) $errors[] = "Email is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";

    // Validate password if provided
    if (!empty($password)) {
        if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
        if ($password !== $confirm_password) $errors[] = "Passwords do not match.";
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
    } else {
        $password_hash = $user['password']; // keep existing password
    }

    // If no errors, update user
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $password_hash, $user_id);

        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            // Update session data
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
        } else {
            $errors[] = "Error updating profile: " . $stmt->error;
        }
        $stmt->close();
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
    --light-gold: rgba(212, 175, 55, 0.1);
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, var(--soft-gray) 0%, #e9ecef 100%);
    color: var(--text-dark);
}

.profile-edit-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    max-width: 700px;
    margin: 50px auto;
}

.profile-edit-card h2 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 1.5rem;
    text-align: center;
    color: var(--dark-navy);
}

.form-label {
    font-weight: 600;
}

.btn-primary-custom {
    background: linear-gradient(135deg, var(--primary-gold), #B8860B);
    border: none;
    border-radius: 12px;
    padding: 12px 24px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
    background: linear-gradient(135deg, #B8860B, var(--primary-gold));
    color: white;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 15px;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 15px;
}
</style>

<div class="profile-edit-card">
    <h2>Edit Profile</h2>

    <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-error">
            <ul class="mb-0">
                <?php foreach($errors as $err): ?>
                    <li><?= $err ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password (leave blank to keep current)</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm New Password</label>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control">
        </div>

        <button type="submit" name="update_profile" class="btn btn-primary-custom w-100">
            <i class="bi bi-pencil-square"></i> Update Profile
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
