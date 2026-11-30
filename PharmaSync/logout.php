<?php
session_start();

// Default redirect for Retailers
$redirect_to = 'login.php'; 

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'SuperAdmin') {
        // If it's the Admin, send them to their special login
        $redirect_to = 'admin_login.php';
    } else {
        // If it's regular Staff
        $redirect_to = 'staff_login.php';
    }
}

// Clear and Destroy everything
session_unset();
session_destroy();

header("Location: " . $redirect_to);
exit();
?>