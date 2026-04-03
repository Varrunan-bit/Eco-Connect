<?php
include("config/db.php");

$message="";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=md5($_POST['password']);

$sql="INSERT INTO volunteers(name,email,phone,password,joined_date)
VALUES('$name','$email','$phone','$password',NOW())";

if($conn->query($sql)){
$message="Registration Successful!";
}else{
$message="Error occurred";
}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Volunteer Registration</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>
<h1>Volunteer Registration</h1>
</header>

<form method="POST">

<h2>Join as Volunteer</h2>

<p style="color:green;"><?php echo $message; ?></p>

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Phone</label>
<input type="text" name="phone">

<label>Password</label>
<input type="password" name="password" required>

<button name="register">Register</button>

</form>

</body>
</html>