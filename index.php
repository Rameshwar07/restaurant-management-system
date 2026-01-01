<?php include "db/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>🍴 Restaurant Management System</header>

<form method="get">
    <input type="text" name="search" placeholder="Search food">
    <select name="category">
        <option value="">All</option>
        <option>Veg</option>
        <option>Non-Veg</option>
    </select>
    <button>Search</button>
</form>

<div class="container">
<?php
$where="WHERE 1";
if(!empty($_GET['search'])){
    $s=$_GET['search'];
    $where.=" AND name LIKE '%$s%'";
}
if(!empty($_GET['category'])){
    $c=$_GET['category'];
    $where.=" AND category='$c'";
}

$q=mysqli_query($conn,"SELECT * FROM food $where");
while($row=mysqli_fetch_assoc($q)){
?>
<div class="card">
<img src="images/<?php echo $row['image']; ?>">
<div class="card-body">
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['category']; ?></p>
<div class="price">₹<?php echo $row['price']; ?></div>
<form action="order.php" method="post">
<input type="hidden" name="food" value="<?php echo $row['name']; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">
Qty <input type="number" name="qty" value="1" min="1"><br><br>
<button>Order Now</button>
</form>
</div>
</div>
<?php } ?>
</div>
</body>
</html>
