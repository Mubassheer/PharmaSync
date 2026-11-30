<?php
session_start();
include 'config.php';
$error = "";

if (isset($_POST['admin_login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass = $_POST['password'];

    // We search only by email first to see if the user exists
    $sql = "SELECT * FROM staff WHERE email='$email' AND role='SuperAdmin'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Now we check the password
        if ($pass == $row['password'] || password_verify($pass, $row['password'])) {
            $_SESSION['staff_id'] = $row['id'];
            $_SESSION['staff_name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            header("Location: agency_dashboard.php");
            exit();
        } else {
            $error = "Password does not match!";
        }
    } else {
        $error = "No SuperAdmin found with this email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login | PharmaSync</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="theme-admin">
    <div class="glass-card" style="border-color: #ff4757;">
        <h2>Super Admin Login</h2>
        <p style="color: #ffdada; font-weight: bold;"><?php echo $error; ?></p>
        <form method="POST">
            <input type="email" name="email" placeholder="Admin Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="admin_login" class="btn" style="background:#ff4757; color:white;">Login as Owner</button>
        </form>
        <a href="index.php" onmouseover="this.style.color='#00d2ff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; transition: 0.3s;">
    EXIT TO PUBLIC SITE
</a>
    </div>
</body>
</html>