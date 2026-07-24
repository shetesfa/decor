<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

$package_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($package_id == 0) {
    header('Location: add-package.php');
    exit;
}

// Get package details
$query = "SELECT * FROM event_packages WHERE id = $package_id";
$result = mysqli_query($conn, $query);
$package = mysqli_fetch_assoc($result);

if(!$package) {
    header('Location: add-package.php');
    exit;
}

// Get events for dropdown
$events_query = "SELECT event_type, name_am, name_en FROM events";
$events_result = mysqli_query($conn, $events_query);

// Handle update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $package_name = mysqli_real_escape_string($conn, $_POST['package_name']);
    $price = floatval($_POST['price']);
    $features = mysqli_real_escape_string($conn, $_POST['features']);
    $package_image = mysqli_real_escape_string($conn, $_POST['package_image']);
    
    $update_query = "UPDATE event_packages SET 
                     event_type = '$event_type',
                     package_name = '$package_name',
                     price = $price,
                     features = '$features',
                     package_image = '$package_image'
                     WHERE id = $package_id";
    
    if(mysqli_query($conn, $update_query)) {
        $success = "Package updated successfully!";
        // Refresh package data
        $result = mysqli_query($conn, $query);
        $package = mysqli_fetch_assoc($result);
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Package - Dan Decor Admin</title>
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
        }
        
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .form-container h2 {
            color: #c46f2e;
            margin-bottom: 30px;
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
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .btn-submit {
            background: #ff914d;
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            margin-right: 10px;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>✏️ Edit Package</h2>
        <a href="add-package.php">← Back to Packages</a>
    </div>
    
    <div class="container">
        <div class="form-container">
            <h2>Edit: <?php echo htmlspecialchars($package['package_name']); ?></h2>
            
            <?php if(isset($success)): ?>
                <div class="success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Event Type *</label>
                    <select name="event_type" required>
                        <?php 
                        mysqli_data_seek($events_result, 0);
                        while($event = mysqli_fetch_assoc($events_result)): 
                            $selected = ($event['event_type'] == $package['event_type']) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $event['event_type']; ?>" <?php echo $selected; ?>>
                            <?php echo $event['name_am']; ?> (<?php echo $event['name_en']; ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Package Name *</label>
                    <input type="text" name="package_name" value="<?php echo htmlspecialchars($package['package_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Price (ETB) *</label>
                    <input type="number" name="price" step="1000" value="<?php echo $package['price']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Features *</label>
                    <textarea name="features" required><?php echo htmlspecialchars($package['features']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Package Image URL</label>
                    <input type="url" name="package_image" value="<?php echo htmlspecialchars($package['package_image']); ?>">
                </div>
                
                <button type="submit" class="btn-submit">💾 Save Changes</button>
                <a href="add-package.php" class="btn-cancel">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>