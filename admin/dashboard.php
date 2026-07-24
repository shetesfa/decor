<?php
session_start();
require_once '../includes/db.php';

// Check if logged in
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// =============================================
// HANDLE ALL POST REQUESTS (ADD/EDIT)
// =============================================

// Handle add event
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_event'])) {
    $event_type = $conn->real_escape_string($_POST['event_type']);
    $name_am = $conn->real_escape_string($_POST['name_am']);
    $name_en = $conn->real_escape_string($_POST['name_en']);
    $description = $conn->real_escape_string($_POST['description']);
    $long_description = $conn->real_escape_string($_POST['long_description']);
    $hero_image = $conn->real_escape_string($_POST['hero_image']);
    $card_image = $conn->real_escape_string($_POST['card_image']);
    $icon_class = $conn->real_escape_string($_POST['icon_class']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $result = $conn->query("SELECT MAX(display_order) as max FROM events");
    $max_order = $result->fetch_assoc()['max'];
    $display_order = ($max_order !== null) ? $max_order + 1 : 1;
    
    $sql = "INSERT INTO events (event_type, name_am, name_en, description, long_description, hero_image, card_image, icon_class, status, display_order) 
            VALUES ('$event_type', '$name_am', '$name_en', '$description', '$long_description', '$hero_image', '$card_image', '$icon_class', '$status', $display_order)";
    $conn->query($sql);
    redirect('dashboard.php');
}

// Handle edit event
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_event'])) {
    $id = (int)$_POST['event_id'];
    $event_type = $conn->real_escape_string($_POST['event_type']);
    $name_am = $conn->real_escape_string($_POST['name_am']);
    $name_en = $conn->real_escape_string($_POST['name_en']);
    $description = $conn->real_escape_string($_POST['description']);
    $long_description = $conn->real_escape_string($_POST['long_description']);
    $hero_image = $conn->real_escape_string($_POST['hero_image']);
    $card_image = $conn->real_escape_string($_POST['card_image']);
    $icon_class = $conn->real_escape_string($_POST['icon_class']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE events SET 
            event_type='$event_type', name_am='$name_am', name_en='$name_en', 
            description='$description', long_description='$long_description', 
            hero_image='$hero_image', card_image='$card_image', 
            icon_class='$icon_class', status='$status' 
            WHERE id=$id";
    $conn->query($sql);
    redirect('dashboard.php');
}

// Handle add package
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_package'])) {
    $event_type = $conn->real_escape_string($_POST['event_type']);
    $package_name = $conn->real_escape_string($_POST['package_name']);
    $price = floatval($_POST['price']);
    $features = $conn->real_escape_string($_POST['features']);
    $package_image = $conn->real_escape_string($_POST['package_image']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $result = $conn->query("SELECT MAX(display_order) as max FROM event_packages WHERE event_type='$event_type'");
    $max_order = $result->fetch_assoc()['max'];
    $display_order = ($max_order !== null) ? $max_order + 1 : 1;
    
    $sql = "INSERT INTO event_packages (event_type, package_name, price, features, package_image, status, display_order) 
            VALUES ('$event_type', '$package_name', $price, '$features', '$package_image', '$status', $display_order)";
    $conn->query($sql);
    redirect('dashboard.php');
}

// Handle edit package
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_package'])) {
    $id = (int)$_POST['package_id'];
    $event_type = $conn->real_escape_string($_POST['event_type']);
    $package_name = $conn->real_escape_string($_POST['package_name']);
    $price = floatval($_POST['price']);
    $features = $conn->real_escape_string($_POST['features']);
    $package_image = $conn->real_escape_string($_POST['package_image']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE event_packages SET 
            event_type='$event_type', package_name='$package_name', price=$price, 
            features='$features', package_image='$package_image', status='$status' 
            WHERE id=$id";
    $conn->query($sql);
    redirect('dashboard.php');
}

// Handle add gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_gallery'])) {
    $event_type = $conn->real_escape_string($_POST['event_type']);
    $media_type = $conn->real_escape_string($_POST['media_type']);
    $media_path = $conn->real_escape_string($_POST['media_path']);
    $caption = $conn->real_escape_string($_POST['caption']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $result = $conn->query("SELECT MAX(display_order) as max FROM event_gallery WHERE event_type='$event_type'");
    $max_order = $result->fetch_assoc()['max'];
    $display_order = ($max_order !== null) ? $max_order + 1 : 1;
    
    $sql = "INSERT INTO event_gallery (event_type, media_type, media_path, caption, status, display_order) 
            VALUES ('$event_type', '$media_type', '$media_path', '$caption', '$status', $display_order)";
    $conn->query($sql);
    redirect('dashboard.php');
}

// Handle edit gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_gallery'])) {
    $id = (int)$_POST['gallery_id'];
    $event_type = $conn->real_escape_string($_POST['event_type']);
    $media_type = $conn->real_escape_string($_POST['media_type']);
    $media_path = $conn->real_escape_string($_POST['media_path']);
    $caption = $conn->real_escape_string($_POST['caption']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE event_gallery SET 
            event_type='$event_type', media_type='$media_type', media_path='$media_path', 
            caption='$caption', status='$status' 
            WHERE id=$id";
    $conn->query($sql);
    redirect('dashboard.php');
}

// Handle update settings
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $site_title = $conn->real_escape_string($_POST['site_title']);
    $contact_email = $conn->real_escape_string($_POST['contact_email']);
    $contact_phone = $conn->real_escape_string($_POST['contact_phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $telegram_bot_token = $conn->real_escape_string($_POST['telegram_bot_token']);
    $telegram_admin_id = $conn->real_escape_string($_POST['telegram_admin_id']);
    
    // Update or insert settings
    $check = $conn->query("SELECT * FROM site_settings WHERE id=1");
    if($check->num_rows > 0) {
        $sql = "UPDATE site_settings SET 
                site_title='$site_title', contact_email='$contact_email', contact_phone='$contact_phone',
                address='$address', telegram_bot_token='$telegram_bot_token', telegram_admin_id='$telegram_admin_id'
                WHERE id=1";
    } else {
        $sql = "INSERT INTO site_settings (site_title, contact_email, contact_phone, address, telegram_bot_token, telegram_admin_id) 
                VALUES ('$site_title', '$contact_email', '$contact_phone', '$address', '$telegram_bot_token', '$telegram_admin_id')";
    }
    $conn->query($sql);
    redirect('dashboard.php');
}

// =============================================
// HANDLE ALL GET REQUESTS (DELETE/TOGGLE/REORDER)
// =============================================

// Event actions
if (isset($_GET['delete_event'])) { 
    $conn->query("DELETE FROM events WHERE id=".(int)$_GET['delete_event']); 
    redirect('dashboard.php'); 
}
if (isset($_GET['toggle_event'])) { 
    $conn->query("UPDATE events SET status = IF(status='active', 'inactive', 'active') WHERE id=".(int)$_GET['toggle_event']); 
    redirect('dashboard.php'); 
}

// Package actions
if (isset($_GET['delete_package'])) { 
    $conn->query("DELETE FROM event_packages WHERE id=".(int)$_GET['delete_package']); 
    redirect('dashboard.php'); 
}
if (isset($_GET['toggle_package'])) { 
    $conn->query("UPDATE event_packages SET status = IF(status='active', 'inactive', 'active') WHERE id=".(int)$_GET['toggle_package']); 
    redirect('dashboard.php'); 
}

// Gallery actions
if (isset($_GET['delete_gallery'])) { 
    $conn->query("DELETE FROM event_gallery WHERE id=".(int)$_GET['delete_gallery']); 
    redirect('dashboard.php'); 
}
if (isset($_GET['toggle_gallery'])) { 
    $conn->query("UPDATE event_gallery SET status = IF(status='active', 'inactive', 'active') WHERE id=".(int)$_GET['toggle_gallery']); 
    redirect('dashboard.php'); 
}

// Inquiry actions
if (isset($_GET['inquiry_status']) && isset($_GET['inquiry_id'])) {
    $conn->query("UPDATE inquiries SET status='".$conn->real_escape_string($_GET['inquiry_status'])."' WHERE id=".(int)$_GET['inquiry_id']);
    redirect('dashboard.php');
}
if (isset($_GET['delete_inquiry'])) { 
    $conn->query("DELETE FROM inquiries WHERE id=".(int)$_GET['delete_inquiry']); 
    redirect('dashboard.php'); 
}

// Reorder actions (AJAX)
if (isset($_POST['action']) && $_POST['action'] == 'reorder_events') {
    header('Content-Type: application/json');
    $orders = json_decode($_POST['orders'], true);
    if(is_array($orders)) {
        foreach($orders as $order) {
            $conn->query("UPDATE events SET display_order = ".(int)$order['order']." WHERE id = ".(int)$order['id']);
        }
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false]);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'reorder_packages') {
    header('Content-Type: application/json');
    $orders = json_decode($_POST['orders'], true);
    if(is_array($orders)) {
        foreach($orders as $order) {
            $conn->query("UPDATE event_packages SET display_order = ".(int)$order['order']." WHERE id = ".(int)$order['id']);
        }
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false]);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'reorder_gallery') {
    header('Content-Type: application/json');
    $orders = json_decode($_POST['orders'], true);
    if(is_array($orders)) {
        foreach($orders as $order) {
            $conn->query("UPDATE event_gallery SET display_order = ".(int)$order['order']." WHERE id = ".(int)$order['id']);
        }
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false]);
    exit;
}

function redirect($url) {
    echo "<script>window.location.href='$url';</script>";
    exit;
}

// =============================================
// FETCH ALL DATA
// =============================================
$events = $conn->query("SELECT * FROM events ORDER BY display_order ASC, id DESC");
$packages = $conn->query("SELECT p.*, e.name_am FROM event_packages p LEFT JOIN events e ON p.event_type = e.event_type ORDER BY p.event_type, p.display_order ASC");
$gallery = $conn->query("SELECT g.*, e.name_am FROM event_gallery g LEFT JOIN events e ON g.event_type = e.event_type ORDER BY g.event_type, g.display_order ASC");
$inquiries = $conn->query("SELECT * FROM inquiries ORDER BY id DESC LIMIT 30");
$settings = $conn->query("SELECT * FROM site_settings WHERE id=1")->fetch_assoc();

// Stats
$total_events = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'];
$total_packages = $conn->query("SELECT COUNT(*) as count FROM event_packages")->fetch_assoc()['count'];
$total_gallery = $conn->query("SELECT COUNT(*) as count FROM event_gallery")->fetch_assoc()['count'];
$total_inquiries = $conn->query("SELECT COUNT(*) as count FROM inquiries")->fetch_assoc()['count'];
$pending_inquiries = $conn->query("SELECT COUNT(*) as count FROM inquiries WHERE status='pending'")->fetch_assoc()['count'];
$active_events = $conn->query("SELECT COUNT(*) as count FROM events WHERE status='active'")->fetch_assoc()['count'];

// Store data for JavaScript editing
$events_data = [];
$events_result = $conn->query("SELECT * FROM events");
while($row = $events_result->fetch_assoc()) { $events_data[$row['id']] = $row; }

$packages_data = [];
$packages_result = $conn->query("SELECT * FROM event_packages");
while($row = $packages_result->fetch_assoc()) { $packages_data[$row['id']] = $row; }

$gallery_data = [];
$gallery_result = $conn->query("SELECT * FROM event_gallery");
while($row = $gallery_result->fetch_assoc()) { $gallery_data[$row['id']] = $row; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Dan Decor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; }
        
        /* Sidebar */
        .sidebar { width: 280px; background: #1a1a2e; color: white; position: fixed; height: 100vh; overflow-y: auto; transition: 0.3s; z-index: 100; }
        .sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h3 { font-size: 24px; }
        .sidebar-header span { color: #ff4757; }
        .sidebar-header p { font-size: 12px; opacity: 0.7; margin-top: 8px; }
        
        /* Menu Items */
        .sidebar-menu { padding: 15px 0; }
        .menu-item { margin-bottom: 5px; }
        .menu-header { display: flex; align-items: center; justify-content: space-between; padding: 12px 25px; cursor: pointer; transition: 0.3s; color: #cbd5e0; }
        .menu-header:hover { background: rgba(255,71,87,0.1); color: #ff4757; }
        .menu-header.active { background: rgba(255,71,87,0.15); color: #ff4757; }
        .menu-title { display: flex; align-items: center; gap: 12px; }
        .menu-title i { width: 24px; }
        .menu-arrow { transition: 0.3s; }
        .menu-arrow.rotated { transform: rotate(90deg); }
        .menu-submenu { display: none; background: rgba(0,0,0,0.2); padding: 5px 0; }
        .menu-submenu.show { display: block; }
        .menu-submenu a { display: flex; align-items: center; gap: 12px; padding: 10px 25px 10px 55px; color: #a0aec0; text-decoration: none; transition: 0.3s; font-size: 0.9rem; }
        .menu-submenu a:hover { background: rgba(255,71,87,0.1); color: #ff4757; }
        .menu-link { display: flex; align-items: center; gap: 12px; padding: 12px 25px; color: #cbd5e0; text-decoration: none; transition: 0.3s; }
        .menu-link:hover { background: rgba(255,71,87,0.1); color: #ff4757; }
        
        /* Main Content */
        .main-content { margin-left: 280px; padding: 20px; transition: 0.3s; }
        .top-bar { background: white; padding: 20px 30px; border-radius: 12px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .logout-btn { background: #ff4757; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; }
        .logout-btn:hover { background: #ff6b81; }
        
        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .stat-info h3 { font-size: 13px; color: #718096; margin-bottom: 8px; }
        .stat-info .number { font-size: 28px; font-weight: 800; color: #1a2a3a; }
        .stat-icon { font-size: 40px; color: #ff4757; opacity: 0.7; }
        
        /* Sections */
        .section { background: white; border-radius: 12px; margin-bottom: 30px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .section-header { padding: 20px 25px; background: #f8f9fa; border-bottom: 1px solid #eef2f6; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .section-header h3 { color: #1a2a3a; font-size: 18px; }
        .btn-add { background: #ff4757; color: white; padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn-add:hover { background: #ff6b81; transform: translateY(-2px); }
        
        /* Tables */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eef2f6; }
        th { background: #fafbfe; font-weight: 600; color: #1a2a3a; }
        tr:hover { background: #fafbfe; }
        
        /* Badges */
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cce5ff; color: #004085; }
        .status-completed { background: #d4edda; color: #155724; }
        
        /* Action Buttons */
        .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-edit, .btn-toggle, .btn-delete, .btn-processing, .btn-completed {
            padding: 5px 12px; border-radius: 5px; font-size: 11px; text-decoration: none; display: inline-block; transition: 0.3s;
        }
        .btn-edit { background: #007bff; color: white; }
        .btn-toggle { background: #ffc107; color: #333; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-processing { background: #17a2b8; color: white; }
        .btn-completed { background: #28a745; color: white; }
        .btn-edit:hover, .btn-toggle:hover, .btn-delete:hover,
        .btn-processing:hover, .btn-completed:hover { opacity: 0.8; transform: translateY(-1px); }
        
        /* Images */
        .img-preview { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        
        /* Grouped Gallery */
        .gallery-group { margin-bottom: 20px; border: 1px solid #eef2f6; border-radius: 12px; overflow: hidden; }
        .gallery-group-header { background: #f8f9fa; padding: 15px 20px; font-weight: 600; color: #1a2a3a; border-bottom: 1px solid #eef2f6; cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
        .gallery-group-header i { transition: 0.3s; }
        .gallery-group-header .rotated { transform: rotate(90deg); }
        .gallery-group-body { display: none; }
        .gallery-group-body.show { display: block; }
        
        /* Drag & Drop */
        .drag-handle { cursor: grab; color: #94a3b8; font-size: 18px; width: 40px; text-align: center; }
        .drag-handle:active { cursor: grabbing; }
        .dragging { opacity: 0.4; background: #f1f5f9; }
        .drag-over { border-top: 3px solid #ff4757; }
        .reorder-info { background: #e2e8f0; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; display: inline-block; }
        
        /* Modals */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto; }
        .modal-content { background: white; width: 90%; max-width: 600px; margin: 50px auto; padding: 30px; border-radius: 12px; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eef2f6; }
        .close-modal { cursor: pointer; font-size: 24px; color: #718096; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #1a2a3a; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: inherit; }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .btn-submit { background: #ff4757; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; }
        .btn-submit:hover { background: #ff6b81; transform: translateY(-2px); }
        
        /* Menu Toggle */
        .menu-toggle { display: none; position: fixed; top: 20px; left: 20px; z-index: 101; background: #ff4757; color: white; padding: 10px; border-radius: 8px; cursor: pointer; }
        @media (max-width: 768px) { .sidebar { transform: translateX(-100%); } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; } }
    </style>
</head>
<body>

<div class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3>Dan<span>Decor</span></h3>
        <p>Admin Panel</p>
    </div>
    
    <div class="sidebar-menu">
        <a href="#" class="menu-link" onclick="showSection('dashboard')"><i class="fas fa-tachometer-alt"></i> Dashboard</a>

        <!-- EVENTS Dropdown -->
        <div class="menu-item">
            <div class="menu-header" onclick="toggleMenu(this)">
                <div class="menu-title"><i class="fas fa-calendar-alt"></i><span>Events</span></div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-submenu">
                <a href="#" onclick="showSection('events')"><i class="fas fa-list"></i> Manage Events</a>
                <a href="#" onclick="showSection('packages')"><i class="fas fa-tags"></i> Event Packages</a>
                <a href="#" onclick="showSection('gallery')"><i class="fas fa-images"></i> Event Gallery</a>
            </div>
        </div>

        <!-- INQUIRIES Dropdown -->
        <div class="menu-item">
            <div class="menu-header" onclick="toggleMenu(this)">
                <div class="menu-title"><i class="fas fa-envelope"></i><span>Inquiries</span></div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </div>
            <div class="menu-submenu">
                <a href="#" onclick="showSection('inquiries')"><i class="fas fa-list"></i> All Inquiries</a>
            </div>
        </div>

        <!-- SETTINGS -->
        <a href="#" class="menu-link" onclick="showSection('settings')"><i class="fas fa-cog"></i> Settings</a>
        
        <!-- LOGOUT -->
        <a href="ai-settings.php" class="menu-link"><i class="fas fa-robot"></i> AI Assistant</a>
        <a href="change-password.php" class="menu-link"><i class="fas fa-key"></i> Change Password</a>
        <a href="logout.php" class="menu-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="main-content" id="mainContent">
    <div class="top-bar">
        <h2>Welcome, Admin! 👋</h2>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- ==================== DASHBOARD SECTION ==================== -->
    <div id="dashboardSection">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-info"><h3>Total Events</h3><div class="number"><?php echo $total_events; ?></div></div><div class="stat-icon"><i class="fas fa-calendar-alt"></i></div></div>
            <div class="stat-card"><div class="stat-info"><h3>Active Events</h3><div class="number"><?php echo $active_events; ?></div></div><div class="stat-icon"><i class="fas fa-check-circle"></i></div></div>
            <div class="stat-card"><div class="stat-info"><h3>Packages</h3><div class="number"><?php echo $total_packages; ?></div></div><div class="stat-icon"><i class="fas fa-tags"></i></div></div>
            <div class="stat-card"><div class="stat-info"><h3>Gallery Items</h3><div class="number"><?php echo $total_gallery; ?></div></div><div class="stat-icon"><i class="fas fa-images"></i></div></div>
            <div class="stat-card"><div class="stat-info"><h3>Total Inquiries</h3><div class="number"><?php echo $total_inquiries; ?></div></div><div class="stat-icon"><i class="fas fa-envelope"></i></div></div>
            <div class="stat-card"><div class="stat-info"><h3>Pending Inquiries</h3><div class="number"><?php echo $pending_inquiries; ?></div></div><div class="stat-icon"><i class="fas fa-clock"></i></div></div>
        </div>
    </div>

    <!-- ==================== EVENTS SECTION (with Drag & Drop) ==================== -->
    <div id="eventsSection" style="display: none;">
        <div class="section">
            <div class="section-header">
                <h3><i class="fas fa-calendar-alt"></i> Manage Events</h3>
                <button class="btn-add" onclick="openAddEventModal()"><i class="fas fa-plus"></i> Add Event</button>
            </div>
            <div class="reorder-info"><i class="fas fa-arrows-alt"></i> Drag and drop rows to reorder events</div>
            <div class="table-container">
                <table id="events-table">
                    <thead>
                        <tr><th style="width:40px;"></th><th>ID</th><th>Icon</th><th>Name (Amharic)</th><th>Name (English)</th><th>Status</th><th style="width:60px;">Order</th><th>Actions</th></tr>
                    </thead>
                    <tbody id="events-tbody">
                        <?php $order_counter = 1; $events->data_seek(0); while($e = $events->fetch_assoc()): ?>
                        <tr data-id="<?php echo $e['id']; ?>">
                            <td class="drag-handle"><i class="fas fa-grip-vertical"></i></td>
                            <td><?php echo $e['id']; ?></td>
                            <td><i class="<?php echo $e['icon_class']; ?>" style="font-size:24px;color:#ff4757;"></i></td>
                            <td><?php echo htmlspecialchars($e['name_am']); ?></td>
                            <td><?php echo htmlspecialchars($e['name_en']); ?></td>
                            <td><span class="status-badge <?php echo $e['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>"><?php echo $e['status']; ?></span></td>
                            <td class="order-display"><?php echo $order_counter++; ?></td>
                            <td class="action-buttons">
                                <a href="#" class="btn-edit" onclick="openEditEventModal(<?php echo $e['id']; ?>)">Edit</a>
                                <a href="?toggle_event=<?php echo $e['id']; ?>" class="btn-toggle" onclick="return confirm('Toggle status?')">Toggle</a>
                                <a href="?delete_event=<?php echo $e['id']; ?>" class="btn-delete" onclick="return confirm('Delete this event? This will also delete related packages and gallery!')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== PACKAGES SECTION (Grouped by Event) ==================== -->
    <div id="packagesSection" style="display: none;">
        <div class="section">
            <div class="section-header">
                <h3><i class="fas fa-tags"></i> Event Packages</h3>
                <button class="btn-add" onclick="openAddPackageModal()"><i class="fas fa-plus"></i> Add Package</button>
            </div>
            <div class="table-container">
                <?php
                $events_for_packages = $conn->query("SELECT event_type, name_am FROM events ORDER BY display_order ASC");
                while($event_pkg = $events_for_packages->fetch_assoc()):
                    $event_packages_list = $conn->query("SELECT * FROM event_packages WHERE event_type = '".$event_pkg['event_type']."' ORDER BY display_order ASC");
                    if($event_packages_list->num_rows > 0):
                ?>
                <div class="gallery-group">
                    <div class="gallery-group-header" onclick="toggleGroup(this)">
                        <span><i class="fas fa-folder-open"></i> <?php echo htmlspecialchars($event_pkg['name_am']); ?> (<?php echo $event_packages_list->num_rows; ?> packages)</span>
                        <i class="fas fa-chevron-right"></i>
                    </div>
                    <div class="gallery-group-body">
                        <table>
                            <thead>
                                <tr><th>ID</th><th>Package Name</th><th>Price</th><th>Features</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php while($pkg = $event_packages_list->fetch_assoc()): 
                                    $features_short = substr(str_replace(',', ', ', $pkg['features']), 0, 60);
                                ?>
                                <tr>
                                    <td><?php echo $pkg['id']; ?></td>
                                    <td><?php echo htmlspecialchars($pkg['package_name']); ?></td>
                                    <td>Br <?php echo number_format($pkg['price'], 2); ?></td>
                                    <td><?php echo $features_short; ?>...</td>
                                    <td><span class="status-badge <?php echo $pkg['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>"><?php echo $pkg['status']; ?></span></td>
                                    <td class="action-buttons">
                                        <a href="#" class="btn-edit" onclick="openEditPackageModal(<?php echo $pkg['id']; ?>)">Edit</a>
                                        <a href="?toggle_package=<?php echo $pkg['id']; ?>" class="btn-toggle" onclick="return confirm('Toggle status?')">Toggle</a>
                                        <a href="?delete_package=<?php echo $pkg['id']; ?>" class="btn-delete" onclick="return confirm('Delete this package?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; endwhile; ?>
                <?php if($total_packages == 0): ?>
                <div style="text-align:center; padding:60px;"><i class="fas fa-tags" style="font-size:48px; color:#ccc;"></i><h3>No Packages</h3><p>Click "Add Package" to create packages for your events.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ==================== GALLERY SECTION (Grouped by Event) ==================== -->
    <div id="gallerySection" style="display: none;">
        <div class="section">
            <div class="section-header">
                <h3><i class="fas fa-images"></i> Event Gallery</h3>
                <button class="btn-add" onclick="openAddGalleryModal()"><i class="fas fa-plus"></i> Add Gallery Item</button>
            </div>
            <div class="table-container">
                <?php
                $events_for_gallery = $conn->query("SELECT event_type, name_am FROM events ORDER BY display_order ASC");
                while($event_gal = $events_for_gallery->fetch_assoc()):
                    $event_gallery_list = $conn->query("SELECT * FROM event_gallery WHERE event_type = '".$event_gal['event_type']."' ORDER BY display_order ASC");
                    if($event_gallery_list->num_rows > 0):
                ?>
                <div class="gallery-group">
                    <div class="gallery-group-header" onclick="toggleGroup(this)">
                        <span><i class="fas fa-folder-open"></i> <?php echo htmlspecialchars($event_gal['name_am']); ?> (<?php echo $event_gallery_list->num_rows; ?> items)</span>
                        <i class="fas fa-chevron-right"></i>
                    </div>
                    <div class="gallery-group-body">
                        <table>
                            <thead>
                                <tr><th>ID</th><th>Preview</th><th>Type</th><th>Caption</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php while($gal = $event_gallery_list->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $gal['id']; ?></td>
                                    <td><img src="<?php echo $gal['media_path']; ?>" class="img-preview" onerror="this.src='https://via.placeholder.com/50'"></td>
                                    <td><?php echo ucfirst($gal['media_type']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($gal['caption'], 0, 40)); ?>...</td>
                                    <td><span class="status-badge <?php echo $gal['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>"><?php echo $gal['status']; ?></span></td>
                                    <td class="action-buttons">
                                        <a href="#" class="btn-edit" onclick="openEditGalleryModal(<?php echo $gal['id']; ?>)">Edit</a>
                                        <a href="?toggle_gallery=<?php echo $gal['id']; ?>" class="btn-toggle" onclick="return confirm('Toggle status?')">Toggle</a>
                                        <a href="?delete_gallery=<?php echo $gal['id']; ?>" class="btn-delete" onclick="return confirm('Delete this item?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; endwhile; ?>
                <?php if($total_gallery == 0): ?>
                <div style="text-align:center; padding:60px;"><i class="fas fa-images" style="font-size:48px; color:#ccc;"></i><h3>No Gallery Items</h3><p>Click "Add Gallery Item" to showcase your work.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ==================== INQUIRIES SECTION ==================== -->
    <div id="inquiriesSection" style="display: none;">
        <div class="section">
            <div class="section-header">
                <h3><i class="fas fa-envelope"></i> Customer Inquiries</h3>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Phone</th><th>Telegram</th><th>Event</th><th>Package</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php while($inq = $inquiries->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $inq['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($inq['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($inq['phone']); ?></td>
                            <td>@<?php echo htmlspecialchars($inq['telegram_username']); ?></td>
                            <td><?php echo htmlspecialchars($inq['event_type']); ?></td>
                            <td><?php echo htmlspecialchars($inq['package_name']); ?></td>
                            <td style="max-width:200px;"><?php echo htmlspecialchars(substr($inq['message'], 0, 50)); ?>...</td>
                            <td><span class="status-badge status-<?php echo $inq['status']; ?>"><?php echo ucfirst($inq['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($inq['created_at'])); ?></td>
                            <td class="action-buttons">
                                <?php if($inq['status'] == 'pending'): ?>
                                    <a href="?inquiry_status=processing&inquiry_id=<?php echo $inq['id']; ?>" class="btn-processing" onclick="return confirm('Mark as processing?')">Process</a>
                                <?php endif; ?>
                                <?php if($inq['status'] == 'processing'): ?>
                                    <a href="?inquiry_status=completed&inquiry_id=<?php echo $inq['id']; ?>" class="btn-completed" onclick="return confirm('Mark as completed?')">Complete</a>
                                <?php endif; ?>
                                <a href="?delete_inquiry=<?php echo $inq['id']; ?>" class="btn-delete" onclick="return confirm('Delete this inquiry?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== SETTINGS SECTION ==================== -->
    <div id="settingsSection" style="display: none;">
        <div class="section">
            <div class="section-header">
                <h3><i class="fas fa-cog"></i> Site Settings</h3>
            </div>
            <div style="padding:25px;">
                <form method="POST">
                    <h4 style="margin:20px 0 15px 0;color:#ff4757;">General Settings</h4>
                    <div class="form-group"><label>Site Title</label><input type="text" name="site_title" value="<?php echo htmlspecialchars($settings['site_title'] ?? 'Dan Decor'); ?>"></div>
                    <div class="form-group"><label>Contact Email</label><input type="email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? 'info@dandecor.com'); ?>"></div>
                    <div class="form-group"><label>Contact Phone</label><input type="text" name="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? '+251-XXX-XXXX'); ?>"></div>
                    <div class="form-group"><label>Address</label><textarea name="address" rows="2"><?php echo htmlspecialchars($settings['address'] ?? 'Addis Ababa, Ethiopia'); ?></textarea></div>
                    
                    <h4 style="margin:20px 0 15px 0;color:#ff4757;">Telegram Bot Settings</h4>
                    <div class="form-group"><label>Bot Token</label><input type="text" name="telegram_bot_token" value="<?php echo htmlspecialchars($settings['telegram_bot_token'] ?? '8366166284:AAHy0WdmmrwWtBpiX4x8xaRQDxAVpdIfsFw'); ?>"></div>
                    <div class="form-group"><label>Admin Chat ID</label><input type="text" name="telegram_admin_id" value="<?php echo htmlspecialchars($settings['telegram_admin_id'] ?? '6823964923'); ?>"></div>
                    
                    <button type="submit" name="update_settings" class="btn-submit">Save Settings</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== EVENT MODAL ==================== -->
<div id="eventModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 id="eventModalTitle">Add Event</h3><span class="close-modal" onclick="closeEventModal()">&times;</span></div>
        <form method="POST" id="eventForm">
            <input type="hidden" name="event_id" id="event_id">
            <div class="form-group"><label>Event Type (slug) *</label><input type="text" name="event_type" id="event_type" placeholder="engagement, wedding, birthday..." required></div>
            <div class="form-group"><label>Name (Amharic) *</label><input type="text" name="name_am" id="name_am" required></div>
            <div class="form-group"><label>Name (English) *</label><input type="text" name="name_en" id="name_en" required></div>
            <div class="form-group"><label>Short Description *</label><textarea name="description" id="description" rows="2" required></textarea></div>
            <div class="form-group"><label>Long Description</label><textarea name="long_description" id="long_description" rows="4"></textarea></div>
            <div class="form-group"><label>Hero Image</label><div class="img-field-wrap">
                <input type="text" name="hero_image" id="hero_image" placeholder="Upload below, or paste an image URL" oninput="syncImgPreview('hero_image')">
                <div class="img-upload-row">
                    <button type="button" class="img-upload-btn" onclick="document.getElementById('hero_image_file').click()"><i class="fas fa-upload"></i> Upload image</button>
                    <input type="file" id="hero_image_file" accept="image/*" style="display:none" onchange="uploadImageFor('hero_image', this)">
                    <span class="img-upload-status" id="hero_image_status"></span>
                </div>
                <img class="img-field-preview" id="hero_image_preview" src="" style="display:none">
            </div></div>
            <div class="form-group"><label>Card Image</label><div class="img-field-wrap">
                <input type="text" name="card_image" id="card_image" placeholder="Upload below, or paste an image URL" oninput="syncImgPreview('card_image')">
                <div class="img-upload-row">
                    <button type="button" class="img-upload-btn" onclick="document.getElementById('card_image_file').click()"><i class="fas fa-upload"></i> Upload image</button>
                    <input type="file" id="card_image_file" accept="image/*" style="display:none" onchange="uploadImageFor('card_image', this)">
                    <span class="img-upload-status" id="card_image_status"></span>
                </div>
                <img class="img-field-preview" id="card_image_preview" src="" style="display:none">
            </div></div>
            <div class="form-group"><label>Icon Class</label><input type="text" name="icon_class" id="icon_class" value="fas fa-calendar-alt"></div>
            <div class="form-group"><label>Status</label><select name="status" id="event_status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
            <button type="submit" name="add_event" id="eventSubmitBtn" class="btn-submit">Save Event</button>
        </form>
    </div>
</div>

<!-- ==================== PACKAGE MODAL ==================== -->
<div id="packageModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 id="packageModalTitle">Add Package</h3><span class="close-modal" onclick="closePackageModal()">&times;</span></div>
        <form method="POST" id="packageForm">
            <input type="hidden" name="package_id" id="package_id">
            <div class="form-group"><label>Event Type *</label><select name="event_type" id="package_event_type" required>
                <option value="">Select Event</option>
                <?php $events_list = $conn->query("SELECT event_type, name_am FROM events ORDER BY display_order ASC"); while($e = $events_list->fetch_assoc()): ?>
                <option value="<?php echo $e['event_type']; ?>"><?php echo $e['name_am']; ?></option>
                <?php endwhile; ?>
            </select></div>
            <div class="form-group"><label>Package Name *</label><input type="text" name="package_name" id="package_name" placeholder="Standard, Premium, Luxury" required></div>
            <div class="form-group"><label>Price (ETB) *</label><input type="number" name="price" id="package_price" required></div>
            <div class="form-group"><label>Features (separate with commas) *</label><textarea name="features" id="package_features" rows="3" placeholder="Floral arch, LED lighting, 100 chairs..." required></textarea></div>
            <div class="form-group"><label>Package Image</label><div class="img-field-wrap">
                <input type="text" name="package_image" id="package_image" placeholder="Upload below, or paste an image URL" oninput="syncImgPreview('package_image')">
                <div class="img-upload-row">
                    <button type="button" class="img-upload-btn" onclick="document.getElementById('package_image_file').click()"><i class="fas fa-upload"></i> Upload image</button>
                    <input type="file" id="package_image_file" accept="image/*" style="display:none" onchange="uploadImageFor('package_image', this)">
                    <span class="img-upload-status" id="package_image_status"></span>
                </div>
                <img class="img-field-preview" id="package_image_preview" src="" style="display:none">
            </div></div>
            <div class="form-group"><label>Status</label><select name="status" id="package_status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
            <button type="submit" name="add_package" id="packageSubmitBtn" class="btn-submit">Save Package</button>
        </form>
    </div>
</div>

<!-- ==================== GALLERY MODAL ==================== -->
<div id="galleryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 id="galleryModalTitle">Add Gallery Item</h3><span class="close-modal" onclick="closeGalleryModal()">&times;</span></div>
        <form method="POST" id="galleryForm">
            <input type="hidden" name="gallery_id" id="gallery_id">
            <div class="form-group"><label>Event Type *</label><select name="event_type" id="gallery_event_type" required>
                <option value="">Select Event</option>
                <?php $events_list = $conn->query("SELECT event_type, name_am FROM events ORDER BY display_order ASC"); while($e = $events_list->fetch_assoc()): ?>
                <option value="<?php echo $e['event_type']; ?>"><?php echo $e['name_am']; ?></option>
                <?php endwhile; ?>
            </select></div>
            <div class="form-group"><label>Media Type *</label><select name="media_type" id="media_type" required>
                <option value="image">Image (JPG/PNG)</option>
                <option value="gif">GIF Animation</option>
                <option value="video">Video (MP4)</option>
            </select></div>
            <div class="form-group"><label>Media File *</label><div class="img-field-wrap">
                <input type="text" name="media_path" id="media_path" placeholder="Upload below, or paste a URL" required oninput="syncImgPreview('media_path')">
                <div class="img-upload-row">
                    <button type="button" class="img-upload-btn" onclick="document.getElementById('media_path_file').click()"><i class="fas fa-upload"></i> Upload image or video</button>
                    <input type="file" id="media_path_file" accept="image/*,video/mp4,video/webm" style="display:none" onchange="uploadImageFor('media_path', this)">
                    <span class="img-upload-status" id="media_path_status"></span>
                </div>
                <img class="img-field-preview" id="media_path_preview" src="" style="display:none">
            </div></div>
            <div class="form-group"><label>Caption</label><input type="text" name="caption" id="caption" placeholder="Description"></div>
            <div class="form-group"><label>Status</label><select name="status" id="gallery_status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
            <button type="submit" name="add_gallery" id="gallerySubmitBtn" class="btn-submit">Save Gallery Item</button>
        </form>
    </div>
</div>

<script>
// Store data for editing
let eventsData = <?php echo json_encode($events_data); ?>;
let packagesData = <?php echo json_encode($packages_data); ?>;
let galleryData = <?php echo json_encode($gallery_data); ?>;

// ==================== TOGGLE FUNCTIONS ====================
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }

function toggleMenu(element) { 
    element.nextElementSibling.classList.toggle('show'); 
    element.querySelector('.menu-arrow').classList.toggle('rotated'); 
    element.classList.toggle('active'); 
}

function toggleGroup(element) { 
    element.nextElementSibling.classList.toggle('show'); 
    element.querySelector('i:last-child').classList.toggle('rotated'); 
}

// ==================== SHOW SECTIONS ====================
function showSection(section) {
    const sections = ['dashboard', 'events', 'packages', 'gallery', 'inquiries', 'settings'];
    sections.forEach(s => { document.getElementById(s + 'Section').style.display = 'none'; });
    document.getElementById(section + 'Section').style.display = 'block';
    if(window.innerWidth <= 768) document.getElementById('sidebar').classList.remove('active');
}

// ==================== EVENT MODALS ====================
function openAddEventModal() { 
    document.getElementById('eventModalTitle').innerText = 'Add Event'; 
    document.getElementById('eventForm').reset(); 
    syncImgPreview('hero_image'); syncImgPreview('card_image');
    document.getElementById('event_id').value = ''; 
    document.getElementById('eventSubmitBtn').name = 'add_event'; 
    document.getElementById('eventModal').style.display = 'block'; 
}

function openEditEventModal(id) { 
    let e = eventsData[id]; 
    if(e) { 
        document.getElementById('eventModalTitle').innerText = 'Edit Event'; 
        document.getElementById('event_id').value = e.id; 
        document.getElementById('event_type').value = e.event_type; 
        document.getElementById('name_am').value = e.name_am; 
        document.getElementById('name_en').value = e.name_en; 
        document.getElementById('description').value = e.description; 
        document.getElementById('long_description').value = e.long_description; 
        document.getElementById('hero_image').value = e.hero_image; 
        syncImgPreview('hero_image');
        document.getElementById('card_image').value = e.card_image; 
        syncImgPreview('card_image');
        document.getElementById('icon_class').value = e.icon_class; 
        document.getElementById('event_status').value = e.status; 
        document.getElementById('eventSubmitBtn').name = 'edit_event'; 
        document.getElementById('eventModal').style.display = 'block'; 
    } 
}

function closeEventModal() { document.getElementById('eventModal').style.display = 'none'; }

// ==================== PACKAGE MODALS ====================
function openAddPackageModal() { 
    document.getElementById('packageModalTitle').innerText = 'Add Package'; 
    document.getElementById('packageForm').reset(); 
    syncImgPreview('package_image');
    document.getElementById('package_id').value = ''; 
    document.getElementById('packageSubmitBtn').name = 'add_package'; 
    document.getElementById('packageModal').style.display = 'block'; 
}

function openEditPackageModal(id) { 
    let p = packagesData[id]; 
    if(p) { 
        document.getElementById('packageModalTitle').innerText = 'Edit Package'; 
        document.getElementById('package_id').value = p.id; 
        document.getElementById('package_event_type').value = p.event_type; 
        document.getElementById('package_name').value = p.package_name; 
        document.getElementById('package_price').value = p.price; 
        document.getElementById('package_features').value = p.features; 
        document.getElementById('package_image').value = p.package_image; 
        syncImgPreview('package_image');
        document.getElementById('package_status').value = p.status; 
        document.getElementById('packageSubmitBtn').name = 'edit_package'; 
        document.getElementById('packageModal').style.display = 'block'; 
    } 
}

function closePackageModal() { document.getElementById('packageModal').style.display = 'none'; }

// ==================== GALLERY MODALS ====================
function openAddGalleryModal() { 
    document.getElementById('galleryModalTitle').innerText = 'Add Gallery Item'; 
    document.getElementById('galleryForm').reset(); 
    syncImgPreview('media_path');
    document.getElementById('gallery_id').value = ''; 
    document.getElementById('gallerySubmitBtn').name = 'add_gallery'; 
    document.getElementById('galleryModal').style.display = 'block'; 
}

function openEditGalleryModal(id) { 
    let g = galleryData[id]; 
    if(g) { 
        document.getElementById('galleryModalTitle').innerText = 'Edit Gallery Item'; 
        document.getElementById('gallery_id').value = g.id; 
        document.getElementById('gallery_event_type').value = g.event_type; 
        document.getElementById('media_type').value = g.media_type; 
        document.getElementById('media_path').value = g.media_path; 
        syncImgPreview('media_path');
        document.getElementById('caption').value = g.caption; 
        document.getElementById('gallery_status').value = g.status; 
        document.getElementById('gallerySubmitBtn').name = 'edit_gallery'; 
        document.getElementById('galleryModal').style.display = 'block'; 
    } 
}

function closeGalleryModal() { document.getElementById('galleryModal').style.display = 'none'; }

// Close modals on outside click
window.onclick = function(event) {
    if (event.target == document.getElementById('eventModal')) closeEventModal();
    if (event.target == document.getElementById('packageModal')) closePackageModal();
    if (event.target == document.getElementById('galleryModal')) closeGalleryModal();
}

// ==================== DRAG AND DROP FOR EVENTS ====================
let eventsDragSrc = null;

function initEventsDragDrop() {
    const tbody = document.getElementById('events-tbody');
    if(!tbody) return;
    const rows = tbody.querySelectorAll('tr');
    rows.forEach(row => {
        row.setAttribute('draggable', 'true');
        row.addEventListener('dragstart', function(e) { eventsDragSrc = this; e.dataTransfer.effectAllowed = 'move'; this.classList.add('dragging'); });
        row.addEventListener('dragover', function(e) { e.preventDefault(); e.dataTransfer.dropEffect = 'move'; return false; });
        row.addEventListener('dragenter', function(e) { this.classList.add('drag-over'); });
        row.addEventListener('dragleave', function(e) { this.classList.remove('drag-over'); });
        row.addEventListener('drop', function(e) {
            e.preventDefault(); e.stopPropagation();
            if(eventsDragSrc !== this) {
                const rows = Array.from(tbody.children);
                const dragIndex = rows.indexOf(eventsDragSrc);
                const dropIndex = rows.indexOf(this);
                if(dragIndex < dropIndex) { this.parentNode.insertBefore(eventsDragSrc, this.nextSibling); }
                else { this.parentNode.insertBefore(eventsDragSrc, this); }
                updateEventsOrderNumbers();
                saveEventsOrder();
            }
            this.classList.remove('drag-over');
            return false;
        });
        row.addEventListener('dragend', function(e) { this.classList.remove('dragging'); document.querySelectorAll('#events-tbody tr').forEach(r => r.classList.remove('drag-over')); });
    });
}

function updateEventsOrderNumbers() {
    const rows = document.querySelectorAll('#events-tbody tr');
    rows.forEach((row, index) => { const orderCell = row.querySelector('.order-display'); if(orderCell) orderCell.textContent = index + 1; });
}

function saveEventsOrder() {
    const rows = document.querySelectorAll('#events-tbody tr');
    const orders = [];
    rows.forEach((row, index) => { const id = row.getAttribute('data-id'); orders.push({ id: id, order: index + 1 }); });
    fetch(window.location.href, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'action=reorder_events&orders=' + encodeURIComponent(JSON.stringify(orders)) })
    .then(response => response.json()).then(data => { if(data.success) showToast('Events reordered!'); });
}

function showToast(message) {
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;bottom:20px;right:20px;background:#10b981;color:white;padding:12px 20px;border-radius:8px;z-index:9999;';
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2000);
}

// Initialize drag and drop
document.addEventListener('DOMContentLoaded', function() {
    initEventsDragDrop();
    showSection('dashboard');
});
</script>
<style>
.img-field-wrap { border: 1.5px dashed #e2e8f0; border-radius: 10px; padding: 10px; }
.img-field-wrap input[type=text] { margin-bottom: 8px; }
.img-upload-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.img-upload-btn { background: #f1f3f7; border: none; padding: 9px 16px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; color: #444; }
.img-upload-btn:hover { background: #e6e9ef; }
.img-upload-status { font-size: 12px; color: #718096; }
.img-field-preview { display: block; margin-top: 10px; max-height: 120px; border-radius: 8px; }
</style>
<script>
function uploadImageFor(fieldId, fileInputEl) {
    const file = fileInputEl.files[0];
    if (!file) return;
    const statusEl = document.getElementById(fieldId + '_status');
    const isVideo = file.type.startsWith('video/');
    const maxSize = isVideo ? 20 * 1024 * 1024 : 5 * 1024 * 1024;
    if (file.size > maxSize) {
        statusEl.textContent = '✗ Too large (max ' + (isVideo ? '20MB' : '5MB') + ')';
        statusEl.style.color = '#c0392b';
        return;
    }
    statusEl.textContent = 'Uploading...';
    statusEl.style.color = '#718096';
    const fd = new FormData();
    fd.append('file', file);
    fetch('upload_image.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                document.getElementById(fieldId).value = data.path;
                statusEl.textContent = '✓ Uploaded';
                statusEl.style.color = '#28a745';
                syncImgPreview(fieldId);
            } else {
                statusEl.textContent = '✗ ' + data.message;
                statusEl.style.color = '#c0392b';
            }
        })
        .catch(() => { statusEl.textContent = '✗ Upload failed, try again'; statusEl.style.color = '#c0392b'; });
}
function syncImgPreview(fieldId) {
    const val = document.getElementById(fieldId).value;
    const img = document.getElementById(fieldId + '_preview');
    if (!img) return;
    if (val && !/\.(mp4|webm)(\?|$)/i.test(val)) {
        img.src = val.startsWith('uploads/') ? '../' + val : val;
        img.style.display = 'block';
        img.onerror = function(){ img.style.display = 'none'; };
    } else {
        img.style.display = 'none';
    }
}
</script>
</body>
</html>