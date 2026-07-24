<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $result = mysqli_query($conn, "SELECT id, password FROM admin_users WHERE username='admin'");
    $row = $result ? mysqli_fetch_assoc($result) : null;

    if (!$row || !password_verify($current, $row['password'])) {
        $error = "Your current password is incorrect.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "New password and confirmation don't match.";
    } else {
        $newHash = password_hash($new, PASSWORD_BCRYPT);
        $id = (int)$row['id'];
        mysqli_query($conn, "UPDATE admin_users SET password='" . mysqli_real_escape_string($conn, $newHash) . "' WHERE id={$id}");
        $success = "Password updated! Use it next time you log in.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Dan Decor Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
        .header { background: #221c17; color: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: white; text-decoration: none; }
        .container { max-width: 480px; margin: 40px auto; background: white; padding: 40px; border-radius: 20px; }
        .form-group label { display:block; font-weight:600; margin-bottom:6px; font-size:14px; }
        input { width: 100%; padding: 12px; margin: 6px 0 16px; border: 1px solid #ddd; border-radius: 10px; font-family: 'Inter', sans-serif; }
        button { background: #ff914d; color: white; border: none; padding: 12px 30px; border-radius: 50px; cursor: pointer; margin-top: 10px; font-weight:600; }
        .success { color: #155724; background:#d4edda; padding:12px 16px; border-radius:10px; margin-bottom: 16px; }
        .error { color: #721c24; background:#f8d7da; padding:12px 16px; border-radius:10px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Change Password</h2>
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
    <div class="container">
        <?php if($success): ?><div class="success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <?php if($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Current password</label><input type="password" name="current_password" required></div>
            <div class="form-group"><label>New password</label><input type="password" name="new_password" required minlength="6"></div>
            <div class="form-group"><label>Confirm new password</label><input type="password" name="confirm_password" required minlength="6"></div>
            <button type="submit">Update Password →</button>
        </form>
    </div>
</body>
</html>
