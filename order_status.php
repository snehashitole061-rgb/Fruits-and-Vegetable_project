<?php
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM orders");
?>

<h2>Order Status</h2>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "Customer: ".$row['customer_name']."<br>";
        echo "Product: ".$row['product_name']."<br>";
        echo "Status: <b>".$row['status']."</b><hr>";
    }
}else{
    echo "No Orders Found";
}
?>