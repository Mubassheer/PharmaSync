<?php
session_start();
include 'config.php';

// Fetch the count of only PENDING orders for the badge
$pending_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Pending'");
$pending_data = mysqli_fetch_assoc($pending_res);
$pending_count = $pending_data['total'];

// 1. Security Check
if (!isset($_SESSION['staff_id'])) {
    header("Location: staff_login.php");
    exit();
}

// --- NEW: Clear History Logic ---
// This deletes only 'Approved' or 'Declined' orders, keeping 'Pending' ones safe.
if (isset($_GET['clear_history'])) {
    mysqli_query($conn, "DELETE FROM orders WHERE status='Approved' OR status='Declined'");
    echo "<script>window.location='agency_dashboard.php';</script>";
    exit();
}

// 2. Logic to add new medicine
if (isset($_POST['add_medicine'])) {
    $name = mysqli_real_escape_string($conn, $_POST['med_name']);
    $batch = mysqli_real_escape_string($conn, $_POST['batch_no']);
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $rack = mysqli_real_escape_string($conn, $_POST['rack']);
    $expiry = $_POST['expiry'];

    $check = mysqli_query($conn, "SELECT id FROM inventory WHERE batch_no='$batch'");
    
    if (mysqli_num_rows($check) > 0) {
        $query = "UPDATE inventory SET stock_quantity = stock_quantity + $qty, price = '$price' WHERE batch_no = '$batch'";
        $msg = "Stock Updated Successfully!";
    } else {
        $query = "INSERT INTO inventory (med_name, batch_no, price, stock_quantity, rack_location, expiry_date) 
                  VALUES ('$name', '$batch', '$price', '$qty', '$rack', '$expiry')";
        $msg = "New Batch Added!";
    }
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('$msg'); window.location='agency_dashboard.php';</script>";
    }
}

// 3. Approve Order (FEFO Logic)
if (isset($_GET['approve_order'])) {
    $ord_id = $_GET['approve_order'];
    $order_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT med_name, quantity FROM orders WHERE id='$ord_id'"));
    $med = $order_info['med_name'];
    $q_needed = $order_info['quantity'];

    $deduct_sql = "UPDATE inventory SET stock_quantity = stock_quantity - $q_needed 
                   WHERE med_name = '$med' AND stock_quantity >= $q_needed 
                   ORDER BY expiry_date ASC LIMIT 1";
    
    if (mysqli_query($conn, $deduct_sql)) {
        mysqli_query($conn, "UPDATE orders SET status='Approved' WHERE id='$ord_id'");
        echo "<script>alert('Order Approved & Stock Deducted!'); window.location='agency_dashboard.php';</script>";
    } else {
        echo "<script>alert('ERROR: Insufficient stock for this specific medicine!'); window.location='agency_dashboard.php';</script>";
    }
}

// Decline Order Logic
if (isset($_GET['decline_order'])) {
    $ord_id = $_GET['decline_order'];
    mysqli_query($conn, "UPDATE orders SET status='Declined' WHERE id='$ord_id'");
    echo "<script>alert('Order has been declined!'); window.location='agency_dashboard.php';</script>";
}

// 4. Admin Controls & Delete
if (isset($_GET['delete_med'])) {
    $m_id = $_GET['delete_med'];
    mysqli_query($conn, "DELETE FROM inventory WHERE id='$m_id'");
    echo "<script>window.location='agency_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="refresh" content="30">
    <title>Agency Console | PharmaSync</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* SCROLLBAR STYLING */
        .table-wrapper::-webkit-scrollbar { width: 8px; }
        .table-wrapper::-webkit-scrollbar-track { background: rgba(0,0,0,0.2); border-radius: 10px; }
        .table-wrapper::-webkit-scrollbar-thumb { background: #00d2ff; border-radius: 10px; }
        
        body { overflow-y: auto; display: block; padding: 40px; background: #0f2027; background: linear-gradient(to right, #2c5364, #203a43, #0f2027); font-family: 'Segoe UI', sans-serif; }
        .dashboard-container { max-width: 1250px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; color: white; margin-bottom: 30px; }
        
        .stats-grid { display: grid; grid-template-columns: 350px 1fr; gap: 20px; }
        .stat-card { background: rgba(255,255,255,0.08); padding: 25px; border-radius: 15px; backdrop-filter: blur(12px); color: white; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 8px 32px rgba(0,0,0,0.3); }
        
        .table-wrapper { height: 350px; overflow-y: auto; margin-top: 15px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); }
        table { width: 100%; border-collapse: collapse; color: white; }
        
        th { position: sticky; top: 0; background: #233e4a; color: #00d2ff; z-index: 5; padding: 12px; text-align: left; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; }
        tr:hover { background: rgba(255,255,255,0.03); }

        .logout-btn { background: #ff4757; color: white; padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: bold; transition: 0.3s; }
        
        .badge-out { background: #ff4757; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; }
        .badge-low { background: #ffa502; color: black; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; }

        .notif-badge { background-color: #ff4757; color: white; font-size: 0.75rem; font-weight: bold; padding: 2px 8px; border-radius: 20px; margin-left: 8px; display: inline-block; vertical-align: middle; box-shadow: 0 0 10px rgba(255, 71, 87, 0.5); animation: pulse 1.5s infinite; }

        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }

        /* --- NEW: Clear History Button Styling --- */
        .btn-clear {
            background: rgba(255, 255, 255, 0.05);
            color: #aaa;
            padding: 5px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.7rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }
        .btn-clear:hover {
            background: #ff4757;
            color: white;
            border-color: #ff4757;
            box-shadow: 0 0 10px rgba(255, 71, 87, 0.4);
        }

        .btn-action-group { display: flex; gap: 8px; }
        .btn-approve, .btn-decline { padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: bold; text-decoration: none; transition: all 0.3s; }
        .btn-approve { background: rgba(35, 213, 171, 0.15); color: #23d5ab; border: 1px solid rgba(35, 213, 171, 0.5); }
        .btn-approve:hover { background: #23d5ab; color: #121212; }
        .btn-decline { background: rgba(255, 71, 87, 0.15); color: #ff4757; border: 1px solid rgba(255, 71, 87, 0.5); }
        .btn-decline:hover { background: #ff4757; color: white; }

        input, button.btn { width: 100%; padding: 12px; margin: 8px 0; border-radius: 8px; border: none; box-sizing: border-box; }
        input { background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.1); }
        button.btn { background: #00d2ff; color: #000; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 15px; }
        .action-link { text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <div>
                <h1>PharmaSync Console</h1>
                <p>User: <strong><?php echo $_SESSION['staff_name']; ?></strong> | Role: <span style="color:#00d2ff"><?php echo $_SESSION['role']; ?></span></p>
            </div>
            <a href="logout.php" class="logout-btn">Logout System</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>📦 Inventory Management</h3>
                <form method="POST">
                    <input type="text" name="med_name" placeholder="Medicine Name" required>
                    <input type="text" name="batch_no" placeholder="Batch No" required>
                    <input type="number" step="0.01" name="price" placeholder="Price per Unit" required>
                    <input type="number" name="quantity" placeholder="Quantity" required>
                    <input type="text" name="rack" placeholder="Rack Location" required>
                    <input type="date" name="expiry" required>
                    <button type="submit" name="add_medicine" class="btn">UPDATE STOCK</button>
                </form>
            </div>

            <div class="stat-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                    <h3>
                        🔔 Incoming Retailer Orders 
                        <?php if($pending_count > 0): ?>
                        <span class="notif-badge"><?php echo $pending_count; ?></span>
                        <?php endif; ?>
                    </h3>
                    <a href="?clear_history=true" class="btn-clear" onclick="return confirm('Wipe all Approved and Declined history?')">🧹 Clear History</a>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr><th>Shop</th><th>Medicine</th><th>Qty</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
                            while($ord = mysqli_fetch_assoc($orders)) {
                                if ($ord['status'] == 'Pending') {
                                    $btn = "<div class='btn-action-group'>
                                                <a href='?approve_order={$ord['id']}' class='btn-approve' onclick='return confirm(\"Approve and deduct stock?\")'>✔ Approve</a>
                                                <a href='?decline_order={$ord['id']}' class='btn-decline' onclick='return confirm(\"Decline this order?\")'>✖ Decline</a>
                                            </div>";
                                    $status_color = "#ffa502";
                                } elseif ($ord['status'] == 'Declined') {
                                    $btn = "<span style='color:#ff4757; font-size:0.8rem; opacity:0.6;'>Closed</span>";
                                    $status_color = "#ff4757";
                                } else {
                                    $btn = "<span style='color:#23d5ab; font-size:0.8rem; opacity:0.6;'>Processed</span>";
                                    $status_color = "#23d5ab";
                                }

                                echo "<tr>
                                        <td>{$ord['retailer_name']}</td>
                                        <td>{$ord['med_name']}</td>
                                        <td>{$ord['quantity']}</td>
                                        <td><span style='color:{$status_color}; font-weight:bold;'>{$ord['status']}</span></td>
                                        <td>$btn</td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="stat-card" style="grid-column: span 2; margin-top: 10px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3>📊 Current Stock Overview</h3>
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="🔍 Search medicine or batch..." style="width: 350px; margin: 0;">
                </div>
                <div class="table-wrapper" style="height: 400px;">
                    <table id="stockTable">
                        <thead>
                            <tr><th>Medicine</th><th>Batch</th><th>Stock</th><th>Rack</th><th>Expiry</th><th>Management</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM inventory ORDER BY med_name ASC");
                            while($row = mysqli_fetch_assoc($res)) {
                                $exp_time = strtotime($row['expiry_date']);
                                $warning = strtotime('+3 months');
                                $color = (time() > $exp_time) ? "#ff4757" : ((time() < $warning) ? "#ffa502" : "white");
                                
                                if($row['stock_quantity'] <= 0) {
                                    $stock_display = "<span class='badge-out'>OUT OF STOCK</span>";
                                } elseif($row['stock_quantity'] < 20) {
                                    $stock_display = "{$row['stock_quantity']} <span class='badge-low'>LOW</span>";
                                } else {
                                    $stock_display = $row['stock_quantity'];
                                }

                                echo "<tr>
                                        <td><strong>{$row['med_name']}</strong></td>
                                        <td>{$row['batch_no']}</td>
                                        <td>$stock_display</td>
                                        <td>{$row['rack_location']}</td>
                                        <td style='color: $color; font-weight:bold;'>{$row['expiry_date']}</td>
                                        <td>
                                            <a href='edit_stock.php?id={$row['id']}' class='action-link' style='color:#00d2ff;'>Edit</a> | 
                                            <a href='?delete_med={$row['id']}' class='action-link' style='color:#ff4757;' onclick='return confirm(\"Clear record?\")'>Delete</a>
                                        </td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function searchTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("stockTable");
        tr = table.getElementsByTagName("tr");
        for (i = 1; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[0]; 
            td2 = tr[i].getElementsByTagName("td")[1]; 
            if (td || td2) {
                txtValue = (td.textContent || td.innerText) + (td2.textContent || td2.innerText);
                tr[i].style.display = (txtValue.toUpperCase().indexOf(filter) > -1) ? "" : "none";
            }
        }
    }
    </script>
</body>
</html>