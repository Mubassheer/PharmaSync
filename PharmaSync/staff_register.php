<?php
include 'config.php';
$msg = "";

if (isset($_POST['register_staff'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM staff WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already exists!";
    } else {
        // Automatically assigns 'Employee' role
        $sql = "INSERT INTO staff (name, email, password, role) VALUES ('$name', '$email', '$pass', 'Employee')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Staff Registered! Please login.'); window.location='staff_login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><title>Staff Registration</title><link rel="stylesheet" href="style.css"></head>
<body class="theme-staff">
    <div class="glass-card" style="border-color: #23a6d5;">
        <h2>Staff Registration</h2>
        <p style="color: #ffdada;"><?php echo $msg; ?></p>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Staff Email" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit" name="register_staff" class="btn" style="background:#23a6d5; color:white;">Register</button>
        </form>
        <div class="link"><a href="staff_login.php">Already registered? Login</a></div><br>
        <a href="index.php" onmouseover="this.style.color='#00d2ff'" onmouseout="this.style.color='rgba(255,255,255,0.7)'" style="color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.8rem; letter-spacing: 1px; transition: 0.3s;">
    EXIT TO PUBLIC SITE
</a>
    </div>
</body>
</html>