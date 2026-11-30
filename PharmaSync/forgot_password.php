<?php
session_start();
include 'config.php';

$msg = "";
$step = 1;
$email = "";

// STEP 1: Check if the Email exists
if (isset($_POST['check_email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $check_query = mysqli_query($conn, "SELECT * FROM retailer WHERE email='$email'");
    
    if (mysqli_num_rows($check_query) > 0) {
        $_SESSION['reset_email'] = $email; // Temporarily remember the email
        $step = 2; 
    } else {
        $msg = "Error: This email is not registered in our system.";
    }
}

// STEP 2: Verify and Save New Password
if (isset($_POST['reset_password'])) {
    $email = $_SESSION['reset_email'];
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_pass = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Check if passwords match
    if ($new_pass !== $confirm_pass) {
        $msg = "Error: Passwords do not match. Please try again.";
        $step = 2;
    } else {
        // SQL to UPDATE the database
        $update_sql = "UPDATE retailer SET password='$new_pass' WHERE email='$email'";
        
        if (mysqli_query($conn, $update_sql)) {
            unset($_SESSION['reset_email']); // Clear the session
            echo "<script>alert('Password Reset Successful! Log in with your new password.'); window.location='login.php';</script>";
            exit();
        } else {
            $msg = "Database Error: Could not update the record.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password | PharmaSync</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .glass-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 8px 24px rgba(0,0,0,0.15); width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #0083b0; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn:hover { background: #00b4db; transform: translateY(-2px); }
        .error { color: #e74c3c; font-size: 0.85rem; margin-bottom: 10px; font-weight: bold; }
    </style>
</head>
<body class="theme-retailer">

<div class="glass-card">
    <h2 style="color: #0083b0;">PharmaSync Reset</h2>
    
    <?php if($msg != "") { echo "<p class='error'>$msg</p>"; } ?>

    <?php if($step == 1) { ?>
        <p>Verify your email to continue</p>
        <form method="POST">
            <input type="email" name="email" placeholder="Your Registered Email" required>
            <button type="submit" name="check_email" class="btn">Verify Account</button>
        </form>
    <?php } else { ?>
        <p>Set your new secure password</p>
        <form method="POST">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit" name="reset_password" class="btn">Update Password</button>
        </form>
    <?php } ?>

    <a href="login.php" style="display:block; margin-top:15px; font-size: 0.8rem; color: #777; text-decoration: none;">Cancel and Go Back</a><br><br>
    <a href="index.php" style="display:block; margin-top:15px; font-size: 0.8rem; color: #777; text-decoration: none;">
    ← Back to Main Home
</a>
</div>

</body>
</html>