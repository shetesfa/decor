<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

// Get all events for dropdown
$events_query = "SELECT event_type, name_am FROM events";
$events_result = mysqli_query($conn, $events_query);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $media_type = mysqli_real_escape_string($conn, $_POST['media_type']);
    $media_path = mysqli_real_escape_string($conn, $_POST['media_path']);
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    $display_order = intval($_POST['display_order']);
    
    $query = "INSERT INTO event_gallery (event_type, media_type, media_path, caption, display_order) 
              VALUES ('$event_type', '$media_type', '$media_path', '$caption', $display_order)";
    
    if(mysqli_query($conn, $query)) {
        $success = "Media added successfully!";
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
    <title>Add Gallery Media - Dan Decor</title>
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
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 30px;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
        }
        button {
            background: #ff914d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            cursor: pointer;
            margin-top: 20px;
        }
        .success {
            color: green;
            margin-bottom: 20px;
        }
        .error {
            color: red;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Add Gallery Media</h2>
        <a href="dashboard.php" style="color: white;">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form method="POST">
            <select name="event_type" required>
                <option value="">Select Event Type</option>
                <?php while($event = mysqli_fetch_assoc($events_result)): ?>
                <option value="<?php echo $event['event_type']; ?>"><?php echo $event['name_am']; ?></option>
                <?php endwhile; ?>
            </select>
            
            <select name="media_type" required>
                <option value="image">Image (JPG/PNG)</option>
                <option value="gif">GIF Animation</option>
                <option value="video">Video (MP4)</option>
            </select>
            
            <input type="url" name="media_path" placeholder="Media URL (from internet or local path)" required>
            <input type="text" name="caption" placeholder="Caption / Description">
            <input type="number" name="display_order" placeholder="Display Order (1,2,3...)" value="1">
            
            <button type="submit">Add to Gallery →</button>
        </form>
        
        <p style="margin-top: 20px; font-size: 0.85rem; color: #666;">
            💡 Tip: You can use images from Pexels, Unsplash, or GIFs from GIPHY<br>
            Example: https://media.giphy.com/media/3o7abB06u9bNzA8LC8/giphy.gif
        </p>
    </div>
</body>
</html>