<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>
<h2>Admin Dashboard</h2>
<a href="add_food.php">Add Food</a> |
<a href="view_orders.php">View Orders</a> |
<a href="logout.php">Logout</a>
