<?php
// Check if data is coming from URL
if (!isset($_GET['product_name']) || !isset($_GET['price'])) {
    echo "❌ Product not selected.";
    exit;
}

// Get values from URL
$product_name = urldecode($_GET['product_name']);
$price = $_GET['price'];
$product_id = $_GET['product_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Place Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f6f6;
        }
        .container {
            width: 350px;
            margin: 60px auto;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #1e7e34;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Place Order</h2>

    <form method="post" action="save_order.php">
        <label>Product Name</label>
        <input type="text" name="product_name" 
               value="<?php echo htmlspecialchars($product_name); ?>" readonly>

        <label>Price (₹)</label>
        <input type="text" name="price" 
               value="<?php echo htmlspecialchars($price); ?>" readonly>

        <label>Quantity</label>
        <input type="number" name="quantity" required min="1">

        <label>Customer Name</label>
        <input type="text" name="customer_name" required
               pattern="[A-Za-z ]+"
               oninput="this.value=this.value.replace(/[^A-Za-z ]/g,'')">

        <label>Address</label>
        <textarea name="address" required></textarea>

        <!-- Hidden product ID -->
        <input type="hidden" name="product_id" 
               value="<?php echo htmlspecialchars($product_id); ?>">

        <button type="submit" name="order">Order Now</button>
    </form>
</div>
</body>
</html>