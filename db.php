<?php
$conn = mysqli_connect("localhost","root","","fruit_veg");

if($conn){

    echo ".";
}else{
    echo "Connection Failed";
}
?>