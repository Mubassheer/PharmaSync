<?php
session_start();
include 'config.php';
$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM staff WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['staff_id'] = $row['id'];
        $_SESSION['staff_name'] = $row['name'];
        $_SESSION['role'] = $row['role'];
        header("Location: agency_dashboard.php");
    } else {
        $error = "Invalid Staff Credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Staff Portal | PharmaSync</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="theme-staff">
    <div class="glass-card" style="border: 2px solid rgba(255,255,255,0.5);">
        <h2>Agency Staff Login</h2>
        <p style="color: #ffdada;"><?php echo $error; ?></p>
        <form method="POST">
            <input type="email" name="email" placeholder="Staff Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn" style="background: #23a6d5; color: white;">Login to System</button>
        </form>
        <div class="link"><a href="staff_register.php">New Member? Click here</a></div><br>
        <a href="index.php" onmouseover="this.style.color='#00d2ff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; transition: 0.3s;">
    EXIT TO PUBLIC SITE
</a>
    </div>
</body>
</html>