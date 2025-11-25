<?php
include("../includes/config.php");

// Require login & admin check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Handle Add Room with Image
if (isset($_POST['add_room'])) {
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $image_url = '';

    // Handle image upload
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['room_image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $newname = 'room_' . uniqid() . '.' . $filetype;
            $upload_path = '../uploads/rooms/';
            
            // Create directory if it doesn't exist
            if (!file_exists($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['room_image']['tmp_name'], $upload_path . $newname)) {
                $image_url = 'uploads/rooms/' . $newname;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO rooms (room_number, type, price, status, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $room_number, $type, $price, $status, $image_url);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_rooms.php");
    exit();
}

// Handle Update Room with Image
if (isset($_POST['update_room'])) {
    $id = $_POST['id'];
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    
    // Check if new image was uploaded
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['room_image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $newname = 'room_' . uniqid() . '.' . $filetype;
            $upload_path = '../uploads/rooms/';
            
            if (!file_exists($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['room_image']['tmp_name'], $upload_path . $newname)) {
                $image_url = 'uploads/rooms/' . $newname;
                
                // Delete old image if exists
                $old_img = $conn->query("SELECT image_url FROM rooms WHERE id=$id")->fetch_assoc();
                if ($old_img['image_url'] && file_exists('../' . $old_img['image_url'])) {
                    unlink('../' . $old_img['image_url']);
                }
                
                $stmt = $conn->prepare("UPDATE rooms SET room_number=?, type=?, price=?, status=?, image_url=? WHERE id=?");
                $stmt->bind_param("ssdssi", $room_number, $type, $price, $status, $image_url, $id);
            }
        }
    } else {
        $stmt = $conn->prepare("UPDATE rooms SET room_number=?, type=?, price=?, status=? WHERE id=?");
        $stmt->bind_param("ssdsi", $room_number, $type, $price, $status, $id);
    }
    
    $stmt->execute();
    $stmt->close();
    header("Location: manage_rooms.php");
    exit();
}

// Handle Delete Room
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Delete image file if exists
    $room = $conn->query("SELECT image_url FROM rooms WHERE id=$id")->fetch_assoc();
    if ($room['image_url'] && file_exists('../' . $room['image_url'])) {
        unlink('../' . $room['image_url']);
    }
    
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_rooms.php");
    exit();
}

// Fetch all rooms
$result = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms - Admin Dashboard</title>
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
            border-left: 4px solid #2c3e50;
        }

        .page-header h1 {
            font-size: 28px;
            color: #2c3e50;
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
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card .icon {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-card .label {
            color: #6c757d;
            font-size: 14px;
        }

        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .form-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e9ecef;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .form-title {
            font-size: 20px;
            font-weight: 600;
            margin: 0;
        }

        .form-content {
            padding: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group input,
        .form-group select {
            padding: 12px 16px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
        }

        .image-upload-wrapper {
            position: relative;
            border: 2px dashed #e9ecef;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #f8f9fa;
        }

        .image-upload-wrapper:hover {
            border-color: #2c3e50;
            background: white;
        }

        .image-upload-wrapper input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .upload-icon {
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 10px;
        }

        .upload-text {
            color: #6c757d;
            font-size: 14px;
        }

        .upload-text strong {
            color: #2c3e50;
        }

        .image-preview {
            max-width: 200px;
            max-height: 150px;
            margin: 10px auto;
            border-radius: 8px;
            object-fit: cover;
            display: none;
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
        }

        .table-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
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

        .room-image-cell {
            width: 100px;
        }

        .room-thumbnail {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .room-thumbnail:hover {
            transform: scale(1.05);
        }

        .no-image {
            width: 80px;
            height: 60px;
            background: #e9ecef;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 24px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-available {
            background: #d4edda;
            color: #155724;
        }

        .status-occupied {
            background: #fff3cd;
            color: #856404;
        }

        .status-maintenance {
            background: #f8d7da;
            color: #721c24;
        }

        .price {
            font-weight: 600;
            color: #28a745;
            font-family: 'Courier New', monospace;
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

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            font-size: 14px;
        }

        .btn-edit {
            background: #495057;
            color: white;
        }

        .btn-edit:hover {
            background: #343a40;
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

        /* Image Modal */
        .image-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            align-items: center;
            justify-content: center;
        }

        .image-modal.show {
            display: flex;
        }

        .image-modal img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 12px;
        }

        .image-modal-close {
            position: absolute;
            top: 20px;
            right: 40px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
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
            
            .form-content {
                padding: 20px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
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
        <h1><i class="fas fa-bed"></i> Room Management</h1>
        <p>Manage all hotel rooms, types, and availability</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-cards">
        <?php
        $total_rooms = $result->num_rows;
        $result->data_seek(0);
        
        $available_count = 0;
        $occupied_count = 0;
        $maintenance_count = 0;
        
        while ($row = $result->fetch_assoc()) {
            switch($row['status']) {
                case 'available': $available_count++; break;
                case 'occupied': $occupied_count++; break;
                case 'maintenance': $maintenance_count++; break;
            }
        }
        $result->data_seek(0);
        ?>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-door-open"></i></div>
            <div class="number"><?= $total_rooms; ?></div>
            <div class="label">Total Rooms</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <div class="number"><?= $available_count; ?></div>
            <div class="label">Available</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-user-friends"></i></div>
            <div class="number"><?= $occupied_count; ?></div>
            <div class="label">Occupied</div>
        </div>
        
        <div class="stat-card">
            <div class="icon"><i class="fas fa-tools"></i></div>
            <div class="number"><?= $maintenance_count; ?></div>
            <div class="label">Maintenance</div>
        </div>
    </div>

    <!-- Add Room Form -->
    <div class="form-container">
        <div class="form-header">
            <h3 class="form-title">
                <i class="fas fa-plus-circle"></i> Add New Room
            </h3>
        </div>
        <div class="form-content">
            <form method="POST" enctype="multipart/form-data" id="addRoomForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-hashtag"></i> Room Number</label>
                        <input type="text" name="room_number" placeholder="e.g., 101, A-12" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-bed"></i> Room Type</label>
                        <input type="text" name="type" placeholder="e.g., Deluxe, Standard" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-peso-sign"></i> Price per Night</label>
                        <input type="number" step="0.01" name="price" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-info-circle"></i> Status</label>
                        <select name="status" required>
                            <option value="">Select Status</option>
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label><i class="fas fa-image"></i> Room Image</label>
                        <div class="image-upload-wrapper" onclick="document.getElementById('roomImage').click()">
                            <input type="file" id="roomImage" name="room_image" accept="image/*" onchange="previewImage(this, 'preview1')">
                            <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <div class="upload-text">
                                <strong>Click to upload</strong> or drag and drop<br>
                                <small>PNG, JPG, WEBP up to 10MB</small>
                            </div>
                            <img id="preview1" class="image-preview">
                        </div>
                    </div>
                </div>
                <button type="submit" name="add_room" class="btn btn-add">
                    <i class="fas fa-plus"></i> Add Room
                </button>
            </form>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list"></i> All Rooms
            </div>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-image"></i> Image</th>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-door-open"></i> Room Number</th>
                        <th><i class="fas fa-bed"></i> Type</th>
                        <th><i class="fas fa-peso-sign"></i> Price</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="room-image-cell">
                                    <?php if (!empty($row['image_url']) && file_exists('../' . $row['image_url'])): ?>
                                        <img src="../<?= htmlspecialchars($row['image_url']); ?>" 
                                             alt="Room <?= htmlspecialchars($row['room_number']); ?>" 
                                             class="room-thumbnail"
                                             onclick="showImageModal(this.src)">
                                    <?php else: ?>
                                        <div class="no-image">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong>#<?= $row['id']; ?></strong></td>
                                <td><?= htmlspecialchars($row['room_number']); ?></td>
                                <td><?= htmlspecialchars($row['type']); ?></td>
                                <td class="price">₱<?= number_format($row['price'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?= $row['status']; ?>">
                                        <?= ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-edit" onclick="editRoom(<?= htmlspecialchars(json_encode($row)); ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="manage_rooms.php?delete=<?= $row['id']; ?>" 
                                           onclick="return confirm('Are you sure you want to delete this room and its image?');" 
                                           class="btn btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">
                                <i class="fas fa-bed"></i>
                                <h3>No rooms found</h3>
                                <p>There are currently no rooms in the system.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="image-modal" onclick="this.classList.remove('show')">
    <span class="image-modal-close">&times;</span>
    <img id="modalImage" src="">
</div>

<script>
// Preview image before upload
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Show image in modal
function showImageModal(src) {
    document.getElementById('modalImage').src = src;
    document.getElementById('imageModal').classList.add('show');
}

// Edit room function
function editRoom(room) {
    const imagePreview = room.image_url ? `<img src="../${room.image_url}" style="max-width: 200px; border-radius: 8px; margin: 10px 0;">` : '';
    
    Swal.fire({
        title: '<i class="fas fa-edit"></i> Edit Room',
        html: `
            <form id="editRoomForm" enctype="multipart/form-data">
                <div style="text-align: left;">
                    ${imagePreview}
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                            <i class="fas fa-hashtag"></i> Room Number
                        </label>
                        <input type="text" id="edit_room_number" value="${room.room_number}" class="swal2-input" style="margin: 0; width: 100%;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                            <i class="fas fa-bed"></i> Room Type
                        </label>
                        <input type="text" id="edit_type" value="${room.type}" class="swal2-input" style="margin: 0; width: 100%;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                            <i class="fas fa-peso-sign"></i> Price per Night
                        </label>
                        <input type="number" step="0.01" id="edit_price" value="${room.price}" class="swal2-input" style="margin: 0; width: 100%;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                            <i class="fas fa-info-circle"></i> Status
                        </label>
                        <select id="edit_status" class="swal2-select" style="margin: 0; width: 100%;">
                            <option value="available" ${room.status === 'available' ? 'selected' : ''}>Available</option>
                            <option value="occupied" ${room.status === 'occupied' ? 'selected' : ''}>Occupied</option>
                            <option value="maintenance" ${room.status === 'maintenance' ? 'selected' : ''}>Maintenance</option>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #495057;">
                            <i class="fas fa-image"></i> Update Image (Optional)
                        </label>
                        <input type="file" id="edit_room_image" accept="image/*" class="swal2-file" style="width: 100%; padding: 10px; border: 1px solid #e9ecef; border-radius: 6px;">
                    </div>
                </div>
            </form>
        `,
        width: 500,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-save"></i> Update Room',
        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
        preConfirm: () => {
            const roomNumber = document.getElementById('edit_room_number').value;
            const type = document.getElementById('edit_type').value;
            const price = document.getElementById('edit_price').value;
            const status = document.getElementById('edit_status').value;
            const imageFile = document.getElementById('edit_room_image').files[0];
            
            if (!roomNumber || !type || !price) {
                Swal.showValidationMessage('Please fill in all required fields');
                return false;
            }
            
            if (parseFloat(price) < 0) {
                Swal.showValidationMessage('Price cannot be negative');
                return false;
            }
            
            // Create form data
            const formData = new FormData();
            formData.append('id', room.id);
            formData.append('room_number', roomNumber);
            formData.append('type', type);
            formData.append('price', price);
            formData.append('status', status);
            formData.append('update_room', '1');
            
            if (imageFile) {
                formData.append('room_image', imageFile);
            }
            
            // Submit form via fetch
            fetch('manage_rooms.php', {
                method: 'POST',
                body: formData
            }).then(response => {
                if (response.ok) {
                    window.location.reload();
                }
            });
            
            return true;
        }
    });
}

// Add loading effect for buttons
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (this.type === 'submit' && this.name === 'add_room') {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding Room...';
            }
        });
    });
    
    // Add drag and drop functionality
    const uploadWrapper = document.querySelector('.image-upload-wrapper');
    if (uploadWrapper) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadWrapper.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadWrapper.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            uploadWrapper.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight(e) {
            uploadWrapper.style.borderColor = '#2c3e50';
            uploadWrapper.style.background = 'white';
        }
        
        function unhighlight(e) {
            uploadWrapper.style.borderColor = '#e9ecef';
            uploadWrapper.style.background = '#f8f9fa';
        }
        
        uploadWrapper.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            document.getElementById('roomImage').files = files;
            previewImage(document.getElementById('roomImage'), 'preview1');
        }
    }
});
</script>

<?php include("../includes/footer.php"); ?>
</body>
</html>