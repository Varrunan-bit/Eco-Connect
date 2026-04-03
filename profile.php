<?php
session_start();
include("config/db.php");

$id=$_SESSION['volunteer_id'];

$sql="SELECT * FROM volunteers WHERE id='$id'";

$result=$conn->query($sql);

$row=$result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Volunteer Profile</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h1>My Profile</h1>

<nav>

<a href="dashboard.php">Dashboard</a>
<a href="events.php">Events</a>
<a href="logout.php">Logout</a>

</nav>

</header>

<section>

<div class="card">

<h3>Name: <?php echo $row['name']; ?></h3>

<p>Email: <?php echo $row['email']; ?></p>

<p>Phone: <?php echo $row['phone']; ?></p>

<p>Joined: <?php echo $row['joined_date']; ?></p>

</div>

</section>

</body>
</html>