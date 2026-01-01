<?php include "../db/db.php"; ?>
<h2>Order Report</h2>
<button onclick="window.print()">Download PDF</button>
<table border="1" cellpadding="10">
<tr><th>ID</th><th>Food</th><th>Qty</th><th>Total</th><th>Date</th></tr>
<?php
$q=mysqli_query($conn,"SELECT * FROM orders");
while($r=mysqli_fetch_assoc($q)){
echo "<tr>
<td>$r[id]</td>
<td>$r[food_name]</td>
<td>$r[quantity]</td>
<td>$r[total]</td>
<td>$r[order_date]</td>
</tr>";
}
?>
</table>
