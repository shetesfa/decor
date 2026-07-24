<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $name_am = mysqli_real_escape_string($conn, $_POST['name_am']);
    $name_en = mysqli_real_escape_string($conn, $_POST['name_en']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $long_description = mysqli_real_escape_string($conn, $_POST['long_description']);
    
    $query = "INSERT INTO events (event_type, name_am, name_en, description, long_description) 
              VALUES ('$event_type', '$name_am', '$name_en', '$description', '$long_description')";
    
    if(mysqli_query($conn, $query)) {
        $success = "Event added successfully!";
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
    <title>Add Event - Dan Decor</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 30px;
        }
        input, textarea {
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
        <h2>Add New Event</h2>
        <a href="dashboard.php" style="color: white;">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form method="POST">
            <input type="text" name="event_type" placeholder="Event Type (e.g., engagement)" required>
            <input type="text" name="name_am" placeholder="Name in Amharic (e.g., ሽምግልና)" required>
            <input type="text" name="name_en" placeholder="Name in English (e.g., Engagement)" required>
            <textarea name="description" rows="2" placeholder="Short description" required></textarea>
            <textarea name="long_description" rows="5" placeholder="Detailed description" required></textarea>
            <button type="submit">Add Event →</button>
        </form>
    </div>
</body>
</html>