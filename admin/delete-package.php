<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['package_id'])) {
    $package_id = intval($_POST['package_id']);
    
    $query = "DELETE FROM event_packages WHERE id = $package_id";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['delete_success'] = "Package deleted successfully!";
    } else {
        $_SESSION['delete_error'] = "Error deleting package: " . mysqli_error($conn);
    }
}

header('Location: add-package.php');
exit;
?>