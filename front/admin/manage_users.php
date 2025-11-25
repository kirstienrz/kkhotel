<?php
include("../includes/config.php");

// Require login & admin check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Handle Update User
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // already hashed in register; keep it raw if you want manual override
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=?, role=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $password, $role, $id);
    $stmt->execute();
    $stmt->close();
}

// Handle Delete User
if (isset($_POST['delete_user'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Fetch users
$query = "SELECT * FROM users ORDER BY id DESC";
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
    <title>Manage Users - Admin Dashboard</title>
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
            border-left: 4px solid #343a40;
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
        }

        .stat-card:hover {
            transform: translateY(-2px);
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
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
        }

        .table-title {
            font-size: 20px;
            font-weight: 600;
            color: #343a40;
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

        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .role-admin {
            background: #343a40;
            color: white;
        }

        .role-user {
            background: #6c757d;
            color: white;
        }

        .password-hidden {
            font-family: 'Courier New', monospace;
            color: #6c757d;
            font-style: italic;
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
            background: #343a40;
            color: white;
        }

        .btn-edit:hover {
            background: #23272b;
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
            color: #343a40 !important;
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
            border-color: #343a40 !important;
            box-shadow: 0 0 0 0.2rem rgba(52, 58, 64, 0.25) !important;
        }

        .swal2-confirm {
            background: #343a40 !important;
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
        <h1><i class="fas fa-users"></i> User Management</h1>
        <p>Manage all system users and their roles</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-cards">
        <?php
        // Calculate stats
        $total_users = $result->num_rows;
        $result->data_seek(0); // Reset result pointer
        
        $admin_count = 0;
        $user_count = 0;
        
        while ($row = $result->fetch_assoc()) {
            if ($row['role'] === 'admin') {
                $admin_count++;
            } else {
                $user_count++;
            }
        }
        $result->data_seek(0); // Reset again for table display
        ?>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-users"></i></div>
            <div class="number"><?= $total_users; ?></div>
            <div class="label">Total Users</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-user-shield"></i></div>
            <div class="number"><?= $admin_count; ?></div>
            <div class="label">Administrators</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-user"></i></div>
            <div class="number"><?= $user_count; ?></div>
            <div class="label">Regular Users</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-user-plus"></i></div>
            <div class="number"><?= date('M Y'); ?></div>
            <div class="label">Current Month</div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list"></i> All Users
            </div>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-user"></i> Name</th>
                        <th><i class="fas fa-envelope"></i> Email</th>
                        <th><i class="fas fa-lock"></i> Password</th>
                        <th><i class="fas fa-user-tag"></i> Role</th>
                        <th><i class="fas fa-clock"></i> Created At</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?= $row['id']; ?></strong></td>
                                <td><?= htmlspecialchars($row['name']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td><span class="password-hidden">••••••••</span></td>
                                <td>
                                    <span class="role-badge role-<?= $row['role']; ?>">
                                        <?= ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td><?= date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-edit" onclick="editUser(<?= htmlspecialchars(json_encode($row)); ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                            <button type="submit" name="delete_user" class="btn btn-delete">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">
                                <i class="fas fa-users-slash"></i>
                                <h3>No users found</h3>
                                <p>There are currently no users in the system.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editUser(user) {
    Swal.fire({
        title: '<i class="fas fa-edit"></i> Edit User',
        html: `
            <div style="text-align: left;">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-user"></i> Full Name
                    </label>
                    <input type="text" id="edit_name" value="${user.name}" placeholder="Enter full name" class="swal2-input" style="margin: 0; width: 100%;" required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input type="email" id="edit_email" value="${user.email}" placeholder="Enter email address" class="swal2-input" style="margin: 0; width: 100%;" required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="text" id="edit_password" value="${user.password}" placeholder="Enter password" class="swal2-input" style="margin: 0; width: 100%;" required>
                    <small style="color: #6c757d; font-size: 12px; display: block; margin-top: 5px;">
                        <i class="fas fa-info-circle"></i> Leave as-is if already hashed, or enter new password
                    </small>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                        <i class="fas fa-user-tag"></i> User Role
                    </label>
                    <select id="edit_role" class="swal2-select" style="margin: 0; width: 100%;">
                        <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Administrator</option>
                        <option value="user" ${user.role === 'user' ? 'selected' : ''}>Regular User</option>
                    </select>
                </div>
            </div>
        `,
        width: 500,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-save"></i> Update User',
        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
        customClass: {
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        },
        preConfirm: () => {
            // Get form values
            const name = document.getElementById('edit_name').value;
            const email = document.getElementById('edit_email').value;
            const password = document.getElementById('edit_password').value;
            const role = document.getElementById('edit_role').value;
            
            // Validate form
            if (!name || !email || !password) {
                Swal.showValidationMessage('Please fill in all required fields');
                return false;
            }
            
            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                Swal.showValidationMessage('Please enter a valid email address');
                return false;
            }
            
            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';
            
            const fields = {
                'id': user.id,
                'name': name,
                'email': email,
                'password': password,
                'role': role,
                'update_user': '1'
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
            if (this.type === 'submit' && this.name === 'delete_user') {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
            }
        });
    });
});
</script>

<?php include("../includes/footer.php"); ?>
</body>
</html> 