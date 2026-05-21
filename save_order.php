<?php
include("db.php");

if(isset($_POST['order'])){

    $product_name  = $_POST['product_name'];
    $price         = $_POST['price'];
    $quantity      = $_POST['quantity'];
    $customer_name = trim($_POST['customer_name']);
    $address       = $_POST['address'];
    $status        = "Placed";

    // 🔹 Basic validation
    if($product_name == "" || $price == "" || $quantity == "" || $customer_name == "" || $address == ""){
        echo "All fields are required!";
        exit;
    }

    // ✅ Customer Name Alphabet Validation
    if(!preg_match("/^[a-zA-Z ]+$/", $customer_name)){
        echo "<script>
                alert('Customer name madhye fakt alphabets ani space allowed aahet!');
                window.history.back();
              </script>";
        exit;
    }

    // 🔹 Insert order
    $query = "INSERT INTO orders 
              (product_name, quantity, price, customer_name, address, status) 
              VALUES 
              ('$product_name', '$quantity', '$price', '$customer_name', '$address', '$status')";

    $result = mysqli_query($conn, $query);

    if($result){
        echo "<script>
                alert('Order placed successfully!');
                window.location.href='orders.php';
              </script>";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>