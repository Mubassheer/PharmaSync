<?php
session_start();
include 'config.php';
$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM retailers WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['retailer_id'] = $row['id'];
        $_SESSION['shop_name'] = $row['shop_name'];
        header("Location: retailer_dashboard.php");
    } else {
        $error = "Access Denied. Check credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Retailer Login | PharmaSync</title>
    <link rel="stylesheet" href="style.css">
    <style>/* This changes the color of the text YOU type */
input {
    color: #333 !important; /* Dark Gray for readability */
    font-weight: 500;
}

/* This changes the color of the "Email Address" and "Password" hints */
input::placeholder {
    color: #777 !important; /* Medium Gray so it's visible but looks like a hint */
    opacity: 1; /* Ensures the color shows fully in all browsers */
}

/* Optional: Make the input background slightly darker so white text would work, 
   OR keep it light and use the dark text above. Let's stick to dark text. */
input {
    background-color: rgba(255, 255, 255, 0.8) !important; 
    border: 1px solid #ddd !important;
}
.links a, .register-link {
    color: #0984e3 !important; /* A nice professional blue */
    text-decoration: none;
    font-weight: bold;
}

.links a:hover {
    text-decoration: underline;
}
</style>
</head>
<body class="theme-retailer">
    <div class="glass-card">
        <h2>PharmaSync Login</h2>
        <p style="color: #54e9ee;"><?php echo $error; ?></p>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" style="color: #060707" required>
            <input type="password" name="password" placeholder="Password" style="color: #060707" required>
            <button type="submit" name="login" class="btn">Login</button>
        </form>
        <div style="text-align: center; margin-top: 10px;">
    <a href="forgot_password.php" style="color: #060707; text-decoration: none; font-size: 0.9rem;">Forgot Password?</a>
</div><br>
        <div class="link" style="text-decoration: none; color: #54e9ee; font-size: 0.85rem; font-weight: bold;">Need access? <a href="register.php" style="text-decoration: none; color: #54e9ee; font-size: 0.85rem; font-weight: bold;" >Register Shop</a></div>
        <hr style="margin: 20px 0; border: 0.5px solid rgba(7, 7, 7, 0.2);">
        
        
    <a href="index.php" style="text-decoration: none; color: #0f0f0f; font-size: 0.85rem; font-weight: bold;">
        ← Back to PharmaSync Home
    </div>
    
</div>
</body>
</html>