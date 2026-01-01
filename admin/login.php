<?php
session_start();
include "../db/db.php";

if(isset($_POST['login'])){
    $u=$_POST['username'];
    $p=$_POST['password'];
    $q=mysqli_query($conn,
    "SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q)==1){
        $_SESSION['admin']=$u;
        header("Location: dashboard.php");
    }else{
        echo "Invalid Login";
    }
}
?>

<form method="post">
<h2>Admin Login</h2>
<input name="username" placeholder="Username"><br><br>
<input type="password" name="password" placeholder="Password"><br><br>
<button name="login">Login</button>
</form>
