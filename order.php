<?php
include "db/db.php";
$food=$_POST['food'];
$price=$_POST['price'];
$qty=$_POST['qty'];
$total=$price*$qty;

mysqli_query($conn,
"INSERT INTO orders(food_name,quantity,total)
VALUES('$food','$qty','$total')");
?>

<h2>🧾 Bill Receipt</h2>
<p>Food: <?php echo $food; ?></p>
<p>Quantity: <?php echo $qty; ?></p>
<p>Total Amount: ₹<?php echo $total; ?></p>
<a href="index.php">⬅ Back</a>
