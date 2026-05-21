<?php
include "db.php";

if(isset($_POST['add_product'])){
    $name  = $_POST['name'];
    $price = $_POST['price'];

    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp_name,"images/".$image_name);

    $query = "INSERT INTO products(name,price,image)
              VALUES('$name','$price','$image_name')";

    if(mysqli_query($conn,$query)){
        header("Location: products.php"); // 🔥 redirect
        exit();
    }else{
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required><br><br>
    <input type="number" name="price" placeholder="Price" required><br><br>
    <input type="file" name="image" required><br><br>

    <button name="add_product">Add Product</button>
</form>

<br>
<a href="products.php">⬅ Back to Products</a>

</body>
</html>