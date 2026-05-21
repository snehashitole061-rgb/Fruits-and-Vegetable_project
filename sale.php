<?php
$conn = mysqli_connect("localhost", "root", "", "fruit_veg");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Stats
$totalOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
$totalProducts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Delivered'"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='pending'"))['total'];

// Recent Orders
$recentOrders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");


// ================== FIXED CHART DATA ==================
$monthlyData = array_fill(1, 12, 0); // Jan(1) to Dec(12) default 0

$chartData = mysqli_query($conn, "
SELECT MONTH(order_date) as month, COUNT(*) as total 
FROM orders 
GROUP BY MONTH(order_date)
");

while($row = mysqli_fetch_assoc($chartData)) {
    $monthlyData[(int)$row['month']] = (int)$row['total'];
}

// Month Names
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

// Values
$totals = array_values($monthlyData);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FreshMart Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
  font-family: Poppins, sans-serif;
  background: #f5f7fa;
  padding: 20px;
}

h1 {
  text-align: center;
}

/* Cards */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
  gap: 20px;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* Chart */
.chart {
  margin-top: 30px;
  background: white;
  padding: 20px;
  border-radius: 10px;
}

/* Table */
.table {
  margin-top: 30px;
  background: white;
  padding: 20px;
  border-radius: 10px;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
}
</style>
</head>

<body>

<h1>📊 FreshMart Dashboard</h1>

<!-- STATS -->
<div class="cards">
  <div class="card">
    <h3>Total Orders</h3>
    <p><?php echo $totalOrders; ?></p>
  </div>

  <div class="card">
    <h3>Total Products</h3>
    <p><?php echo $totalProducts; ?></p>
  </div>

  <div class="card">
    <h3>Delivered</h3>
    <p><?php echo $delivered; ?></p>
  </div>

  <div class="card">
    <h3>Placed</h3>
    <p><?php echo $pending; ?></p>
  </div>
</div>

<!-- CHART -->
<div class="chart">
  <h3>Monthly Orders</h3>
  <canvas id="myChart"></canvas>
</div>

<!-- TABLE -->
<div class="table">
  <h3>Recent Orders</h3>

  <table>
    <tr>
      <th>Product</th>
      <th>Customer</th>
      <th>Qty</th>
      <th>Status</th>
      <th>Date</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($recentOrders)) { ?>
    <tr>
      <td><?php echo $row['product_name']; ?></td>
      <td><?php echo $row['customer_name']; ?></td>
      <td><?php echo $row['Quantity']; ?></td>
      <td><?php echo $row['status']; ?></td>
      <td><?php echo $row['order_date']; ?></td>
    </tr>
    <?php } ?>

  </table>
</div>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($months); ?>,
    datasets: [{
      label: 'Orders',
      data: <?php echo json_encode($totals); ?>,
      backgroundColor: '#34d399'
    }]
  },
  options: {
    scales: {
      y: {
        beginAtZero: true
      }
    }
  }
});
</script>

</body>
</html>