<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaSync | The Future of Medicine Supply</title>
    <style>
        /* --- 1. BOOMBASTIC ANIMATED BACKGROUND --- */
        body, html {
            margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #0083b0);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: white; overflow-x: hidden; scroll-behavior: smooth;
        }
        @keyframes gradientBG { 0% {background-position: 0% 50%;} 50% {background-position: 100% 50%;} 100% {background-position: 0% 50%;} }

        /* Floating Background Elements */
        .floating-shape {
            position: absolute; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(5px);
            border-radius: 50%; animation: float 10s infinite ease-in-out; z-index: -1;
        }
        .shape1 { width: 300px; height: 300px; top: -100px; left: -100px; animation-delay: 0s; }
        .shape2 { width: 400px; height: 400px; bottom: -150px; right: -100px; animation-delay: 2s; }
        .shape3 { width: 200px; height: 200px; top: 40%; left: 50%; animation-delay: 4s; }
        @keyframes float { 0% {transform: translateY(0px) rotate(0deg);} 50% {transform: translateY(-20px) rotate(10deg);} 100% {transform: translateY(0px) rotate(0deg);} }

        /* --- 2. GLASSMORPHISM NAVBAR --- */
        nav {
            position: fixed; top: 0; width: 100%; display: flex; justify-content: space-between; align-items: center;
            padding: 15px 50px; background: rgba(0, 0, 0, 0.2); backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255,255,255,0.1); z-index: 100; box-sizing: border-box;
        }
        .logo { font-size: 1.8rem; font-weight: bold; letter-spacing: 2px; color: #00d2ff; }
        .nav-links a { color: white; text-decoration: none; margin: 0 15px; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: #00d2ff; }
        .login-btn-nav {
            background: linear-gradient(90deg, #00d2ff 0%, #3a7bd5 100%);
            border: none; padding: 10px 25px; border-radius: 25px; color: white;
            font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(0, 210, 255, 0.4);
        }
        .login-btn-nav:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 210, 255, 0.6); }

        /* --- 3. HERO SECTION --- */
        .hero { height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 0 20px; }
        .hero h1 { font-size: 4rem; margin-bottom: 10px; text-shadow: 2px 2px 10px rgba(0,0,0,0.5); }
        .tagline { font-size: 1.5rem; color: #ccc; margin-bottom: 30px; max-width: 800px; }
        
        /* --- 4. CONTACT SECTION (MUBASSHEER'S CARD) --- */
        .contact-section { padding: 100px 20px; display: flex; justify-content: center; align-items: center; flex-direction: column; }
        .contact-card {
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; width: 100%; max-width: 800px;
            display: flex; gap: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .contact-left { flex: 1; border-right: 1px solid rgba(255,255,255,0.2); padding-right: 20px; }
        .contact-right { flex: 1; padding-left: 20px; }
        .promise-text { font-style: italic; color: #e0e0e0; font-size: 1.1rem; line-height: 1.6; }
        .contact-info p { margin: 15px 0; font-size: 1.1rem; display: flex; align-items: center; }
        .contact-info a { color: #00d2ff; text-decoration: none; font-weight: bold; }
        
        .pulse-dot { height: 12px; width: 12px; background-color: #2ed573; border-radius: 50%; display: inline-block; margin-right: 10px; box-shadow: 0 0 10px #2ed573; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% {transform: scale(0.95); box-shadow: 0 0 0 0 rgba(46, 213, 115, 0.7);} 70% {transform: scale(1); box-shadow: 0 0 0 10px rgba(46, 213, 115, 0);} 100% {transform: scale(0.95); box-shadow: 0 0 0 0 rgba(46, 213, 115, 0);} }
        .hours { color: #f1c40f; font-weight: bold; font-size: 1.2rem; }

        /* --- 5. THE LOGIN MODAL (POPUP) --- */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px); display: flex; justify-content: center; align-items: center;
            z-index: 1000; opacity: 0; pointer-events: none; transition: 0.3s ease;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        .modal-box {
            background: rgba(25, 42, 86, 0.9); border: 1px solid rgba(0, 210, 255, 0.3);
            padding: 40px; border-radius: 20px; text-align: center; width: 400px;
            transform: translateY(-50px); transition: 0.4s ease; box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .modal-overlay.active .modal-box { transform: translateY(0); }
        .modal-box h2 { margin-top: 0; color: white; margin-bottom: 30px; }
        .portal-option {
            display: block; width: 100%; padding: 15px; margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.1); color: white; text-decoration: none;
            border-radius: 10px; font-weight: bold; transition: 0.3s; border: 1px solid transparent;
        }
        .portal-option:hover { background: rgba(0, 210, 255, 0.2); border-color: #00d2ff; transform: scale(1.02); }
        .close-btn { margin-top: 20px; background: transparent; color: #ff4757; border: none; cursor: pointer; font-weight: bold; font-size: 1rem; }
    </style>
</head>
<body>

    <div class="floating-shape shape1"></div>
    <div class="floating-shape shape2"></div>
    <div class="floating-shape shape3"></div>

    <nav>
        <div class="logo">PharmaSync ⚕️</div>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#contact">Support Desk</a>
        </div>
        <button class="login-btn-nav" onclick="openModal()">Secure Login</button>
    </nav>

    <section class="hero" id="home">
        <h1>PharmaSync</h1>
        <p class="tagline">The Future of Medicine Supply.<br>Shivamogga’s Fastest Medical Supply Chain, Digitalized.</p>
        <button class="login-btn-nav" style="padding: 15px 40px; font-size: 1.2rem;" onclick="openModal()">Access Portals</button>
    </section>

    <section class="contact-section" id="contact">
        <h2 style="font-size: 2.5rem; margin-bottom: 40px;">Official Support Desk</h2>
        
        <div class="contact-card">
            <div class="contact-left">
                <h3 style="color: #00d2ff; margin-top: 0;">Agency Commitment</h3>
                <p class="promise-text">"Empowering your pharmacy with genuine stock and lightning-fast delivery. Your community's health is our shared priority. We are here to ensure you never run out of what matters most."</p>
            </div>
            
            <div class="contact-right">
                <h3 style="margin-top: 0; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 10px;">
                    MOHAMMED MUBASSHEER <br> <span style="font-size: 0.9rem; color: #ccc; font-weight: normal;">Support & Operations Head</span>
                </h3>
                <div class="contact-info">
                    <p><span class="pulse-dot"></span> <span class="hours">10:00 AM — 11:30 PM</span> (At your service)</p>
                    <p>📧 Email: <a href="mailto:mubasshmeer@gmail.com">mubasshmeer@gmail.com</a></p>
                    <p>📞 Direct Line: <a href="tel:+919036623343">+91 9036623343</a></p>
                </div>
            </div>
        </div>
    </section>

    <footer style="text-align: center; padding: 20px; background: rgba(0,0,0,0.5); color: #aaa; font-size: 0.9rem;">
        &copy; 2024 PharmaSync | Built for Shivamogga's Medical Network.
    </footer>

    <div class="modal-overlay" id="loginModal">
        <div class="modal-box">
            <h2>Select Your Portal</h2>
            
            <a href="login.php" class="portal-option">🏥 Medical Shop (Retailer)</a>
            
            <a href="staff_login.php" class="portal-option">📋 Agency Staff</a>
            <a href="admin_login.php" class="portal-option" style="border-left: 4px solid #ff4757;">🛡️ Super Admin</a>
            
            <button class="close-btn" onclick="closeModal()">Cancel</button>
        </div>
    </div>

    <script>
        const modal = document.getElementById('loginModal');

        function openModal() {
            modal.classList.add('active');
        }

        function closeModal() {
            modal.classList.remove('active');
        }

        // Close modal if user clicks outside the box
        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>