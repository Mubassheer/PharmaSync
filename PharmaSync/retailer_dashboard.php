<?php
session_start();
include 'config.php';

// Security Check
if (!isset($_SESSION['retailer_id'])) {
    header("Location: login.php");
    exit();
}

// Logic to handle the final order submission
if (isset($_POST['submit_order'])) {
    $retailer_name = $_SESSION['shop_name'];
    $cart_data = json_decode($_POST['cart_json'], true);
    $type = $_POST['order_type'];

    foreach ($cart_data as $item) {
        $name = $item['name'];
        $qty = $item['qty'];
        $sql = "INSERT INTO orders (retailer_name, med_name, quantity, order_type, status) 
                VALUES ('$retailer_name', '$name', '$qty', '$type', 'Pending')";
        mysqli_query($conn, $sql);
    }
    echo "<script>alert('Order Placed Successfully!'); window.location='retailer_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PharmaStore | Retailer Portal</title>
    <style>
        :root { 
            --primary: #00b894; /* Professional Mint Green */
            --secondary: #0984e3; 
            --bg: #f0f3f7; /* Soft Blue-Gray background instead of pure white */
            --card: #ffffff; 
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg); /* This gives it a soft, techy feel */
            background-image: radial-gradient(#d1d8e0 0.5px, transparent 0.5px); /* Subtle dots pattern */
            background-size: 20px 20px; 
            margin: 0; 
            padding-bottom: 100px; 
        }

        /* Make the Navbar pop with a gradient */
        nav { 
            background: linear-gradient(135deg, #ffffff 0%, #f9f9f9 100%);
            border-bottom: 2px solid var(--primary);
            padding: 15px 50px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: sticky; 
            top: 0; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
            z-index: 100; 
        }
        
        .logo { font-weight: 900; font-size: 1.5rem; color: var(--primary); }
        .search-container { flex: 0.6; }
        #searchBox { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd; background: #f9f9f9; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }

        /* Product Cards */
        .card { background: white; border-radius: 15px; padding: 20px; text-align: center; transition: 0.3s; border: 1px solid #eee; position: relative; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .med-icon { font-size: 40px; margin-bottom: 10px; display: block; }
        .med-name { font-weight: bold; font-size: 1.1rem; margin: 10px 0 5px; }
        .med-price { color: #555; font-size: 0.9rem; margin-bottom: 15px; }
        .expiry-tag { font-size: 0.7rem; color: #ff7675; font-weight: bold; margin-bottom: 10px; display: block; }

        /* Add to Cart Button Logic */
        .add-btn { background: white; border: 1px solid var(--primary); color: var(--primary); padding: 8px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .add-btn:hover { background: var(--primary); color: white; }
        
        .qty-controls { display: none; justify-content: center; align-items: center; gap: 15px; }
        .qty-controls button { background: var(--primary); color: white; border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; font-weight: bold; }
        .qty-val { font-weight: bold; color: #2d3436; }

        /* Bottom Cart Bar (The Blinkit Style) */
        .cart-bar { position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 800px; background: #2d3436; color: white; padding: 15px 30px; border-radius: 15px; display: none; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.3); z-index: 1000; }
        .view-cart-btn { background: var(--primary); color: white; border: none; padding: 10px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        
        /* New styling for the Not Found Message */
        #no-results-msg {
            display: none; 
            grid-column: 1 / -1; /* Spans across all grid columns */
            text-align: center; 
            padding: 40px; 
            background: white; 
            border-radius: 15px; 
            border: 2px dashed #ff7675; 
            color: #ff7675; 
            font-size: 1.2rem; 
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav>
    <div style="background: linear-gradient(to right, #00b894, #00cec9); padding: 40px 20px; color: white; text-align: center; margin-bottom: 30px; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; box-shadow: 0 10px 20px rgba(0,184,148,0.2);">
    <h1 style="margin: 0; font-size: 2.2rem;">Welcome to the Pharmacy Store</h1>
    <p style="opacity: 0.9;">Order medicines, track inventory, and grow your business.</p>
</div>
    <div class="logo">PharmaSync 💊</div>
    <div class="search-container">
        <input type="text" id="searchBox" placeholder="Search medicines (e.g. Dolo, Paracetamol...)" onkeyup="filterMeds()">
    </div>
    <div style="font-weight: bold;">Shop: <?php echo $_SESSION['shop_name']; ?> | <a href="logout.php" style="color: #ff7675; text-decoration: none;">Logout</a></div>
</nav>

<div class="container">
    <h2 style="color: #2d3436;">Available Medicines</h2>
    <div class="grid" id="medGrid">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM inventory WHERE stock_quantity > 0");
        
        // Check if there are absolutely no medicines in the database to begin with
        if(mysqli_num_rows($res) == 0) {
            echo "<div style='grid-column: 1 / -1; text-align: center; color: #ff7675; font-weight: bold;'>No inventory available currently.</div>";
        }

        while($row = mysqli_fetch_assoc($res)) {
            echo "
            <div class='card' data-name='{$row['med_name']}'>
                <span class='med-icon'>📦</span>
                <div class='med-name'>{$row['med_name']}</div>
                <div class='med-price'>₹{$row['price']} / unit</div>
                <span class='expiry-tag'>Exp: {$row['expiry_date']}</span>
                
                <button class='add-btn' id='add-{$row['id']}' onclick='addToCart(\"{$row['med_name']}\", {$row['price']}, {$row['id']})'>ADD</button>
                
                <div class='qty-controls' id='ctrl-{$row['id']}'>
                    <button onclick='updateQty({$row['id']}, -1)'>-</button>
                    <span class='qty-val' id='qty-{$row['id']}'>1</span>
                    <button onclick='updateQty({$row['id']}, 1)'>+</button>
                </div>
            </div>";
        }
        ?>
        <div id="no-results-msg">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
            Item or medicine not available.
        </div>
    </div>
</div>

<div class="cart-bar" id="cartBar">
    <div id="cartDetails">0 Items | ₹0.00</div>
    <form method="POST">
        <input type="hidden" name="cart_json" id="cartJson">
        <select name="order_type" style="padding: 8px; border-radius: 5px; margin-right: 10px;">
            <option value="Home Delivery">Home Delivery</option>
            
        </select>
        <button type="submit" name="submit_order" class="view-cart-btn">PLACE ORDER</button>
    </form>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
    let cart = {};

    function addToCart(name, price, id) {
        document.getElementById('add-' + id).style.display = 'none';
        document.getElementById('ctrl-' + id).style.display = 'flex';
        cart[id] = { name: name, price: price, qty: 1 };
        updateCartUI();
    }

    function updateQty(id, change) {
        cart[id].qty += change;
        if (cart[id].qty <= 0) {
            delete cart[id];
            document.getElementById('add-' + id).style.display = 'inline-block';
            document.getElementById('ctrl-' + id).style.display = 'none';
        } else {
            document.getElementById('qty-' + id).innerText = cart[id].qty;
        }
        updateCartUI();
    }

    function updateCartUI() {
        let totalItems = 0;
        let totalPrice = 0;
        let cartArray = [];

        for (let id in cart) {
            totalItems += cart[id].qty;
            totalPrice += cart[id].qty * cart[id].price;
            cartArray.push(cart[id]);
        }

        const bar = document.getElementById('cartBar');
        if (totalItems > 0) {
            bar.style.display = 'flex';
            document.getElementById('cartDetails').innerText = totalItems + " Items | ₹" + totalPrice.toFixed(2);
            document.getElementById('cartJson').value = JSON.stringify(cartArray);
        } else {
            bar.style.display = 'none';
        }
    }

    function filterMeds() {
        let input = document.getElementById('searchBox').value.toUpperCase();
        let cards = document.getElementsByClassName('card');
        let visibleCount = 0; // Track how many cards are showing

        for (let card of cards) {
            let name = card.getAttribute('data-name').toUpperCase();
            if (name.includes(input)) {
                card.style.display = "block";
                visibleCount++; // Increase count if match found
            } else {
                card.style.display = "none";
            }
        }

        // Logic to show/hide the "Not Found" message
        let noResultsMsg = document.getElementById('no-results-msg');
        if (visibleCount === 0 && cards.length > 0) {
            noResultsMsg.style.display = "block"; // Show if 0 matches
        } else {
            noResultsMsg.style.display = "none"; // Hide if there are matches
        }
    }
</script>

</body>
</html>