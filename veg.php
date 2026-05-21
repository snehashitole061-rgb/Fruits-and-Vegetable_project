<?php
// No DB needed here (since products are static)
$products = [
    ["product_id"=>30,"name"=>"Bellpepper","price"=>60,"img"=>"Bellpepper.jpg"],
    ["product_id"=>31,"name"=>"Beetroot","price"=>50,"img"=>"Beet.jpg"],
    ["product_id"=>32,"name"=>"Bitter Gourd","price"=>80,"img"=>"Bitter Gourd.jpg"],
    ["product_id"=>33,"name"=>"Brinjal","price"=>70,"img"=>"Brinjal.jpg"],
    ["product_id"=>34,"name"=>"Carrot","price"=>100,"img"=>"Carrot.jpg"],
    ["product_id"=>35,"name"=>"Cashewapple","price"=>50,"img"=>"CashewApple.jpg"],
    ["product_id"=>36,"name"=>"Cauliflower","price"=>60,"img"=>"Cauliflower.jpg"],
    ["product_id"=>37,"name"=>"Chili","price"=>120,"img"=>"Chili.jpg"],
    ["product_id"=>38,"name"=>"Coriander","price"=>80,"img"=>"Coriander.jpg"],
    ["product_id"=>39,"name"=>"Corn","price"=>140,"img"=>"corn.jpg"],
    ["product_id"=>40,"name"=>"Cucumber","price"=>180,"img"=>"Cucumber.jpg"],
    ["product_id"=>41,"name"=>"Fenugreek","price"=>20,"img"=>"Fenugreek.jpg"],
    ["product_id"=>42,"name"=>"Garlic","price"=>200,"img"=>"Garlic.jpg"],
    ["product_id"=>43,"name"=>"Ginger","price"=>100,"img"=>"Ginger.jpg"],
    ["product_id"=>44,"name"=>"Green Beans","price"=>40,"img"=>"GreenBeans.jpg"],
    ["product_id"=>45,"name"=>"Green Flower","price"=>60,"img"=>"greenflower.jpg"],
    ["product_id"=>46,"name"=>"Green Cabbage","price"=>80,"img"=>"greengabbage.jpg"],
    ["product_id"=>47,"name"=>"Green Leafy","price"=>20,"img"=>"GreenLeafy.jpg"],
    ["product_id"=>48,"name"=>"Green Sorrel","price"=>20,"img"=>"GreenSorrel.jpg"],
    ["product_id"=>49,"name"=>"Okra","price"=>60,"img"=>"Okra.jpg"],
    ["product_id"=>50,"name"=>"Onion","price"=>50,"img"=>"onion.jpg"],
    ["product_id"=>51,"name"=>"Peas","price"=>100,"img"=>"peas.jpg"],
    ["product_id"=>52,"name"=>"Potato","price"=>30,"img"=>"potato.jpg"],
    ["product_id"=>53,"name"=>"Pumpkin","price"=>100,"img"=>"Pumpkin.jpg"],
    ["product_id"=>54,"name"=>"Radish","price"=>80,"img"=>"radish.jpg"],
    ["product_id"=>55,"name"=>"Ridge","price"=>140,"img"=>"Ridge.jpg"],
    ["product_id"=>56,"name"=>"Ridge Gourd","price"=>40,"img"=>"Ridgegourd.jpg"],
    ["product_id"=>57,"name"=>"Spinach","price"=>20,"img"=>"Spinach.jpg"],
    ["product_id"=>58,"name"=>"Spring Onion","price"=>40,"img"=>"Springonion.jpg"],
    ["product_id"=>59,"name"=>"Sweet Potato","price"=>100,"img"=>"SweetPotato.jpg"],
    ["product_id"=>60,"name"=>"Taro","price"=>40,"img"=>"Taro.jpg"],
    ["product_id"=>61,"name"=>"Tomato","price"=>80,"img"=>"Tomato.jpg"],
    ["product_id"=>62,"name"=>"Matki","price"=>200,"img"=>"Matki.jpg"],
    ["product_id"=>63,"name"=>"Cluster Beans","price"=>120,"img"=>"Cluster Beans.jpg"],
    ["product_id"=>64,"name"=>"Red Bell Pepper","price"=>80,"img"=>"Red Bell paper.jpg"],
    ["product_id"=>65,"name"=>"Endive","price"=>100,"img"=>"Endive.jpg"],
    ["product_id"=>66,"name"=>"Dandelion Greens","price"=>70,"img"=>"Dandelion Greens.jpg"],
    ["product_id"=>67,"name"=>"Mint","price"=>80,"img"=>"Mint.jpg"],
    ["product_id"=>67,"name"=>"Mint","price"=>80,"img"=>"Mint.jpg"],
    
    
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Vegetables Products</title>

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#f4f6f5;
}
.header{
    background:#2e7d32;
    color:#fff;
    padding:15px;
    text-align:center;
    font-size:24px;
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

<div class="header">Fresh Vegetables Products</div>

<div class="products">

<?php foreach($products as $p){ ?>
    <div class="card">
        <img src="images/<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">

        <h3><?php echo htmlspecialchars($p['name']); ?></h3>

        <div class="price">₹<?php echo htmlspecialchars($p['price']); ?> / kg</div>

        <!-- IMPORTANT FIX -->
        <a class="btn" href="order.php?product_id=<?php echo $p['product_id']; ?>&product_name=<?php echo urlencode($p['name']); ?>&price=<?php echo $p['price']; ?>">
            Order Now
        </a>
    </div>
<?php } ?>

</div>

</body>
</html>