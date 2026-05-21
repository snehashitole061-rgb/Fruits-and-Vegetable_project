<?php
$conn = mysqli_connect("localhost", "root", "", "fruit_veg");

if ($conn) {
    echo "Database connected";
} else {
    echo "Database not connected";
}
?>