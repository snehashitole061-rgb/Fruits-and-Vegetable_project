<?php if($row['status'] == 'Pending'){ ?>
    <a href="orders.php?place_id=<?php echo $row['id']; ?>"
       onclick="return confirm('Order placed karaycha ahe ka?');"
       style="
         background:#f39c12;
         color:white;
         padding:6px 12px;
         border-radius:4px;
         text-decoration:none;
         font-size:14px;
       ">
       Placed
    </a>
<?php } else { ?>
    <span style="
        background:#27ae60;
        color:white;
        padding:5px 10px;
        border-radius:12px;
        font-size:13px;
    ">
        Placed
    </span>
<?php } ?>