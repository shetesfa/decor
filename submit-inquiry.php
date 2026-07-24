<?php
require_once 'includes/db.php';
require_once 'includes/telegram.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $telegram_username = mysqli_real_escape_string($conn, $_POST['telegram_username']);
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $package_name = mysqli_real_escape_string($conn, $_POST['package_name']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Insert into database
    $query = "INSERT INTO inquiries (name, phone, telegram_username, event_type, package_name, message) 
              VALUES ('$name', '$phone', '$telegram_username', '$event_type', '$package_name', '$message')";
    
    if(mysqli_query($conn, $query)) {
        // Send Telegram notification
        $telegram_message = "🔔 *NEW ORDER REQUEST RECEIVED!* 🔔\n\n";
        $telegram_message .= "👤 *Name:* $name\n";
        $telegram_message .= "📞 *Phone:* $phone\n";
        $telegram_message .= "📱 *Telegram:* @$telegram_username\n";
        $telegram_message .= "🎉 *Event:* $event_type\n";
        $telegram_message .= "📦 *Package:* $package_name\n";
        $telegram_message .= "💬 *Message:* $message\n";
        $telegram_message .= "📅 *Date:* " . date('Y-m-d H:i:s');

        sendTelegramNotification($conn, $telegram_message);

        echo json_encode(['success' => true, 'message' => '✅ Order request sent successfully! We will contact you within 24 hours on Telegram.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>