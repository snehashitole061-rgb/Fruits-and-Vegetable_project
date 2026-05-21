<?php
include "db.php";

// Static products (fruits)
$products = [
    ["product_id"=>1,"name"=>"Apple","price"=>120,"img"=>"apple.jpg"],
    ["product_id"=>2,"name"=>"Avocado","price"=>130,"img"=>"avocado.jpg"],
    ["product_id"=>3,"name"=>"Blueberry","price"=>190,"img"=>"blueberry.jpg"],
    ["product_id"=>4,"name"=>"Blackberry","price"=>400,"img"=>"blackberry.jpg"],
    ["product_id"=>5,"name"=>"Banana","price"=>50,"img"=>"banana.jpg"],
    ["product_id"=>6,"name"=>"Cherry","price"=>150,"img"=>"cherry.jpg"],
    ["product_id"=>7,"name"=>"Coconut","price"=>60,"img"=>"Cocount.jpg"],
    ["product_id"=>8,"name"=>"Custard Apple","price"=>70,"img"=>"CustardApple.jpg"],
    ["product_id"=>9,"name"=>"Dragon Fruit","price"=>180,"img"=>"Dragon.jpg"],
    ["product_id"=>10,"name"=>"Dates","price"=>100,"img"=>"dates.jpg"],
    ["product_id"=>10,"name"=>"Dates","price"=>100,"img"=>"dates.jpg"],
];

// DB products
$db_products = [];
$result = mysqli_query($conn,"SELECT * FROM products");

while($row = mysqli_fetch_assoc($result)){
    $db_products[] = [
        "product_id" => $row['product_id'],   // DB id
        "name" => $row['name'],
        "price" => $row['price'],
        "img" => $row['image']
    ];
}

// Merge
$all_products = array_merge($products, $db_products);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fruit Products</title>

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#f4f6f5;
}
.header{
    background:linear-gradient(to right,#2e7d32,#66bb6a);
    color:#fff;
    padding:15px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
}
.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    padding:30px;
}
.card{
    background:#fff;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    padding:15px;
    text-align:center;
    transition:0.3s;
}
.card:hover{
    transform:translateY(-8px);
}
.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:12px;
}
.card h3{
    margin:10px 0 5px;
    color:#333;
}
.price{
    color:#e53935;
    font-size:18px;
    margin-bottom:10px;
}
.btn{
    display:inline-block;
    background:#2e7d32;
    color:#fff;
    padding:10px 25px;
    border-radius:25px;
    text-decoration:none;
}
.btn:hover{
    background:#1b5e20;
}
</style>

</head>
<body>

<div class="header">Fresh Fruit Products</div>

<div class="products">

<?php foreach($all_products as $p){ ?>
    <div class="card">
        <img src="images/<?php echo htmlspecialchars($p['img']); ?>" 
             alt="<?php echo htmlspecialchars($p['name']); ?>">

        <h3><?php echo htmlspecialchars($p['name']); ?></h3>

        <div class="price">₹<?php echo htmlspecialchars($p['price']); ?> / kg</div>

        <a class="btn" 
           href="order.php?product_id=<?php echo $p['product_id']; ?>&product_name=<?php echo urlencode($p['name']); ?>&price=<?php echo $p['price']; ?>">
           Order Now
        </a>
    </div>
<?php } ?>

</div>

</body>
</html>