<?php
$conn = mysqli_connect("localhost", "root", "", "fruit_veg");
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

/* =======================
   DELETE ORDER
   ======================= */
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM orders WHERE id='$id'");
    echo "<script>alert('🗑️ Order Deleted Successfully!');</script>";
    echo "<script>window.location='orders.php';</script>";
    exit;
}

/* =======================
   UPDATE STATUS
   ======================= */
if (isset($_GET['update_id'])) {
    $id = intval($_GET['update_id']);
    $get = mysqli_query($conn, "SELECT status FROM orders WHERE id='$id'");
    $row = mysqli_fetch_assoc($get);
    $current_status = trim($row['status']);

    if (strcasecmp($current_status, 'Placed') == 0) {
        $new_status = 'Dispatched';
        $update = "UPDATE orders SET status='$new_status' WHERE id='$id'";
    } elseif (strcasecmp($current_status, 'Dispatched') == 0) {
        $new_status = 'Delivered';
        $update = "UPDATE orders SET status='$new_status', delivered_date=NOW() WHERE id='$id'";
    } else {
        $update = "";
    }

    if ($update != "" && mysqli_query($conn, $update)) {
        echo "<script>alert('✅ Order Updated to $new_status');</script>";
        echo "<script>window.location='orders.php';</script>";
        exit;
    }
}

/* =======================
   SEARCH FEATURE
   ======================= */
$where = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE product_name LIKE '%$search%' 
              OR customer_name LIKE '%$search%' 
              OR address LIKE '%$search%' 
              OR status LIKE '%$search%'";
}

/* =======================
   FETCH ORDERS
   ======================= */
$q = mysqli_query($conn, "SELECT * FROM orders $where ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Orders | FreshMart</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
        }
        h2 {
            text-align: center;
            color: #1b5e20;
            margin-top: 25px;
            font-size: 26px;
        }

        /* Search Bar */
        .search-bar {
            text-align: center;
            margin: 20px auto;
            padding: 10px;
        }
        .search-bar input {
            padding: 10px 14px;
            width: 300px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        .search-bar button, .search-bar a {
            padding: 10px 18px;
            margin-left: 6px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        .search-bar button {
            background: #28a745;
            color: white;
        }
        .search-bar a {
            background: #007bff;
            color: white;
            text-decoration: none;
        }

        /* Table Container */
        .table-container {
            width: 95%;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #1b5e20;
            color: #fff;
            padding: 12px;
            font-size: 15px;
        }
        td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }

        tr:hover {
            background: #f6f6f6;
            transition: 0.2s;
        }

        /* Buttons */
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 13px;
        }
        .btn-green { background: #28a745; }
        .btn-blue { background: #007bff; }
        .btn-red { background: #dc3545; }
        .btn:hover { opacity: 0.85; }

        /* Status Colors */
        .placed { color: #ff9800; font-weight: bold; }
        .dispatched { color: #2196f3; font-weight: bold; }
        .delivered { color: #388e3c; font-weight: bold; }

        /* Responsive */
        @media (max-width: 768px) {
            th, td {
                font-size: 12px;
                padding: 8px;
            }
            .search-bar input {
                width: 70%;
            }
        }
    </style>
</head>
<body>

<h2>📦 All Orders</h2>

<!-- 🔍 Search Bar -->
<div class="search-bar">
    <form method="get">
        <input type="text" name="search" placeholder="Search by product, customer, city or status"
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button type="submit">Search</button>
        <a href="orders.php">Reset</a>
    </form>
</div>

<div class="table-container">
<table>
<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Customer</th>
    <th>Address</th>
    <th>Status</th>
    <th>Order Date</th>
    <th>Delivered Date</th>
    <th>Update Status</th>
    <th>Delete</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($q)) { 
    $status = trim($row['status']);
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
    <td>₹<?php echo $row['price']; ?></td>
    <td><?php echo $row['Quantity']; ?></td>
    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
    <td><?php echo htmlspecialchars($row['address']); ?></td>
    <td class="<?php echo strtolower($status); ?>"><?php echo $status; ?></td>
    <td><?php echo date("d M Y, h:i A", strtotime($row['order_date'])); ?></td>
    <td>
        <?php 
        if ($row['delivered_date'] != NULL) {
            echo date("d M Y, h:i A", strtotime($row['delivered_date']));
        } else {
            echo "-";
        }
        ?>
    </td>
    <td>
        <?php if ($status == "Placed") { ?>
            <a class="btn btn-green" href="orders.php?update_id=<?php echo $row['id']; ?>">Mark as Dispatched</a>
        <?php } elseif ($status == "Dispatched") { ?>
            <a class="btn btn-blue" href="orders.php?update_id=<?php echo $row['id']; ?>">Mark as Delivered</a>
        <?php } elseif ($status == "Delivered") { ?>
            ✅ Delivered 🚚 

        <?php } ?>
    </td>
    <td>
        <a class="btn btn-red" href="orders.php?delete_id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>