<?php include "../db/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Food</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="add-food-bg">

<form method="post" style="background:white; padding:20px; width:300px; margin:50px auto; border-radius:10px;">
<h2>Add Food Item</h2>

<input name="name" placeholder="Food Name"><br><br>
<input name="price" placeholder="Price"><br><br>
<input name="image" placeholder="Image name"><br><br>

<select name="category">
<option>Veg</option>
<option>Non-Veg</option>
</select><br><br>

<button name="add">Add Food</button>
</form>

<?php
if(isset($_POST['add'])){
mysqli_query($conn,
"INSERT INTO food(name,price,image,category)
VALUES('$_POST[name]','$_POST[price]','$_POST[image]','$_POST[category]')");
echo "<p style='text-align:center;color:white;'>Food Added Successfully</p>";
}
?>

</body>
</html>
