<?php
include 'config.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: agency_dashboard.php");
    exit();
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM inventory WHERE id='$id'"));

if(isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $qty = $_POST['qty'];
    $rack = mysqli_real_escape_string($conn, $_POST['rack']);
    $price = $_POST['price'];
    
    $query = "UPDATE inventory SET med_name='$name', stock_quantity='$qty', rack_location='$rack', price='$price' WHERE id='$id'";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Stock Updated Successfully!'); window.location='agency_dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Stock | PharmaSync</title>
    <style>
        /* --- 1. THEME ALIGNMENT --- */
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        /* --- 2. THE GLASS CARD --- */
        .edit-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .edit-container h2 {
            margin-top: 0;
            color: #00d2ff;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        /* --- 3. STYLED INPUTS --- */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #ccc;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: #00d2ff;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 10px rgba(0, 210, 255, 0.3);
        }

        /* --- 4. BUTTONS --- */
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-save {
            flex: 2;
            padding: 12px;
            background: linear-gradient(90deg, #00d2ff, #3a7bd5);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4);
        }

        .btn-cancel {
            flex: 1;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            background: rgba(255, 71, 87, 0.2);
            border-color: #ff4757;
            color: #ff4757;
        }
    </style>
</head>
<body>

    <div class="edit-container">
        <h2>Update Medicine</h2>
        <p style="text-align:center; color:#aaa; margin-top:-20px; margin-bottom:30px; font-size:0.85rem;">
            Editing record for <strong><?php echo $data['med_name']; ?></strong>
        </p>

        <form method="POST">
            <div class="form-group">
                <label>Medicine Name</label>
                <input type="text" name="name" value="<?php echo $data['med_name']; ?>" required>
            </div>

            <div class="form-group">
                <label>Batch Number (Static)</label>
                <input type="text" value="<?php echo $data['batch_no']; ?>" disabled style="opacity: 0.5; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label>Current Stock Quantity</label>
                <input type="number" name="qty" value="<?php echo $data['stock_quantity']; ?>" required>
            </div>

            <div class="form-group">
                <label>Unit Price (₹)</label>
                <input type="number" step="0.01" name="price" value="<?php echo $data['price']; ?>" required>
            </div>

            <div class="form-group">
                <label>Rack Location</label>
                <input type="text" name="rack" value="<?php echo $data['rack_location']; ?>" required>
            </div>

            <div class="btn-group">
                <button type="submit" name="update" class="btn-save">Save Changes</button>
                <a href="agency_dashboard.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>