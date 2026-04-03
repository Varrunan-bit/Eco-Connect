<?php
session_start();
include("config/db.php");

$error="";

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=md5($_POST['password']);

$sql="SELECT * FROM volunteers 
WHERE email='$email' AND password='$password'";

$result=$conn->query($sql);

if($result->num_rows>0){

$row=$result->fetch_assoc();

$_SESSION['volunteer_id']=$row['id'];
$_SESSION['name']=$row['name'];

header("Location: dashboard.php");

}else{

$error="Invalid login details";

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Volunteer Login</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>
<h1>Volunteer Login</h1>
</header>

<form method="POST">

<h2>Login</h2>

<p style="color:red;"><?php echo $error; ?></p>

<label>Email</label>
<input type="email" name="email">

<label>Password</label>
<input type="password" name="password">

<button name="login">Login</button>

</form>

</body>
</html>