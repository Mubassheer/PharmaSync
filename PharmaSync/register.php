<?php
include 'config.php';
$msg = "";

if (isset($_POST['register'])) {
    $shop = mysqli_real_escape_string($conn, $_POST['shop_name']);
    $owner = mysqli_real_escape_string($conn, $_POST['owner_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM retailers WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already registered!";
    } else {
        $sql = "INSERT INTO retailers (shop_name, owner_name, email, phone, password) VALUES ('$shop', '$owner', '$email', '$phone', '$pass')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration Successful! Please Login'); window.location='login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Retailer Registration | PharmaSync</title>
    <link rel="stylesheet" href="style.css">
    <style>::after/* This changes the color of the text YOU type */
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
.links a, .login-link {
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
        <h2>Retailer Join Request</h2>
        <p style="font-size: 0.8rem; margin-bottom: 15px;">Register your medical shop with our agency</p>
        <form method="POST">
            <input type="text" name="shop_name" placeholder="Medical Shop Name" style="text-decoration: none; color: #070707;" required>
            <input type="text" name="owner_name" placeholder="Owner Full Name"style="text-decoration: none; color: #0b0b0b;" required>
            <input type="email" name="email" placeholder="Business Email" style="text-decoration: none; color: #090909;" required>
            <input type="text" name="phone" placeholder="Contact Number" style="text-decoration: none; color: #0d0d0d;" required>
            <input type="password" name="password" placeholder="Create Secure Password" style="text-decoration: none; color: #090909;" required>
            <button type="submit" name="register" class="btn">Send Request</button>
        </form>
        <div class="link" style="text-decoration: none; color: #5ddcf6; font-size: 0.9rem;">Already a partner? <a href="login.php" style="text-decoration: none; color: #5ddcf6; font-size: 0.9rem;">Login here</a></div><br>
        <div style="text-align: center; margin-top: 20px;">
    <a href="index.php" style="text-decoration: none; color: #0083b0; font-size: 0.9rem;">
        Return to Homepage
    </a>
</div>
    </div>
</body>
</html>