<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

// Get all events for dropdown
$events_query = "SELECT event_type, name_am, name_en FROM events ORDER BY id";
$events_result = mysqli_query($conn, $events_query);

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $package_name = mysqli_real_escape_string($conn, $_POST['package_name']);
    $price = floatval($_POST['price']);
    $features = mysqli_real_escape_string($conn, $_POST['features']);
    $package_image = mysqli_real_escape_string($conn, $_POST['package_image']);
    
    // Check if package already exists for this event
    $check_query = "SELECT * FROM event_packages WHERE event_type = '$event_type' AND package_name = '$package_name'";
    $check_result = mysqli_query($conn, $check_query);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error = "Package '$package_name' already exists for this event!";
    } else {
        $query = "INSERT INTO event_packages (event_type, package_name, price, features, package_image) 
                  VALUES ('$event_type', '$package_name', $price, '$features', '$package_image')";
        
        if(mysqli_query($conn, $query)) {
            $success = "Package added successfully!";
            // Clear form
            $_POST = array();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

// Get existing packages for display
$packages_query = "SELECT ep.*, e.name_am FROM event_packages ep 
                   JOIN events e ON ep.event_type = e.event_type 
                   ORDER BY ep.event_type, ep.price";
$packages_result = mysqli_query($conn, $packages_query);
$existing_packages = mysqli_fetch_all($packages_result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Package - Dan Decor Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
        }
        
        .header {
            background: #221c17;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header a {
            color: white;
            text-decoration: none;
            background: #ff914d;
            padding: 8px 20px;
            border-radius: 50px;
            transition: 0.3s;
        }
        
        .header a:hover {
            background: #ffae6e;
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .form-container h2 {
            color: #c46f2e;
            margin-bottom: 30px;
            font-size: 1.8rem;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #5d4230;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 18px;
            border: 1.8px solid #f5ddc4;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: 0.2s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #ff914d;
            box-shadow: 0 0 0 3px rgba(255, 145, 77, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn-submit {
            background: #ff914d;
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            width: auto;
        }
        
        .btn-submit:hover {
            background: #ffae6e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 145, 77, 0.3);
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        
        .btn-delete:hover {
            background: #c82333;
            transform: scale(1.05);
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #28a745;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #dc3545;
        }
        
        .packages-list {
            background: white;
            padding: 30px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .packages-list h2 {
            color: #c46f2e;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }
        
        .package-item {
            background: #fffaf5;
            border: 1px solid #ffe6d5;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        
        .package-item:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .package-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .package-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ff914d;
        }
        
        .package-event {
            background: #ff914d20;
            padding: 4px 12px;
            border-radius: 20px;
            color: #c46f2e;
            font-weight: 600;
        }
        
        .package-price {
            font-size: 1.8rem;
            font-weight: 800;
            color: #c46f2e;
        }
        
        .package-features {
            color: #5d4230;
            margin: 15px 0;
            line-height: 1.6;
        }
        
        .package-image {
            max-width: 100px;
            max-height: 60px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }
        
        .package-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 2px solid #ffe6d5;
        }
        
        @media (max-width: 768px) {
            .form-container, .packages-list {
                padding: 20px;
            }
            .package-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>📦 Package Management</h2>
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <!-- Add Package Form -->
        <div class="form-container">
            <h2>➕ Add New Package</h2>
            
            <?php if(isset($success)): ?>
                <div class="success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>🎉 Select Event *</label>
                    <select name="event_type" required>
                        <option value="">-- Choose Event --</option>
                        <?php 
                        mysqli_data_seek($events_result, 0);
                        while($event = mysqli_fetch_assoc($events_result)): 
                            $selected = (isset($_POST['event_type']) && $_POST['event_type'] == $event['event_type']) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $event['event_type']; ?>" <?php echo $selected; ?>>
                            <?php echo $event['name_am']; ?> (<?php echo $event['name_en']; ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>📦 Package Name *</label>
                    <input type="text" name="package_name" placeholder="e.g., Standard, Premium, Luxury" 
                           value="<?php echo isset($_POST['package_name']) ? htmlspecialchars($_POST['package_name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>💰 Price (ETB) *</label>
                    <input type="number" name="price" step="1000" placeholder="e.g., 15000" 
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>✨ Features / What's Included *</label>
                    <textarea name="features" placeholder="List features separated by commas&#10;e.g., Basic floral decor, Arch, 50 chairs, Simple lighting" required><?php echo isset($_POST['features']) ? htmlspecialchars($_POST['features']) : ''; ?></textarea>
                    <small style="color: #7a5a44;">💡 Separate each feature with a comma</small>
                </div>
                
                <div class="form-group">
                    <label>🖼️ Package Image URL</label>
                    <input type="url" name="package_image" placeholder="https://example.com/image.jpg" 
                           value="<?php echo isset($_POST['package_image']) ? htmlspecialchars($_POST['package_image']) : ''; ?>">
                    <small style="color: #7a5a44;">💡 Leave empty for default image</small>
                </div>
                
                <button type="submit" class="btn-submit">✨ Add Package ✨</button>
            </form>
        </div>
        
        <!-- Existing Packages List -->
        <div class="packages-list">
            <h2>📋 Current Packages</h2>
            
            <?php if(count($existing_packages) > 0): ?>
                <?php foreach($existing_packages as $package): ?>
                <div class="package-item">
                    <div class="package-header">
                        <div>
                            <span class="package-title"><?php echo htmlspecialchars($package['package_name']); ?></span>
                            <span class="package-event"><?php echo htmlspecialchars($package['name_am']); ?></span>
                        </div>
                        <div class="package-price">Br <?php echo number_format($package['price'], 2); ?></div>
                    </div>
                    
                    <div class="package-features">
                        <strong>✨ Features:</strong><br>
                        <?php 
                        $features = explode(',', $package['features']);
                        foreach($features as $feature): ?>
                            • <?php echo trim($feature); ?><br>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if(!empty($package['package_image'])): ?>
                    <img src="<?php echo htmlspecialchars($package['package_image']); ?>" alt="Package image" class="package-image">
                    <?php endif; ?>
                    
                    <div class="package-actions">
                        <form method="POST" action="delete-package.php" style="display: inline;" onsubmit="return confirm('Delete this package?')">
                            <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
                            <button type="submit" class="btn-delete">🗑️ Delete</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #7a5a44; padding: 40px;">No packages added yet. Create your first package above! ✨</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>