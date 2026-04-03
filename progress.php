<?php
session_start();
include("config/db.php");

$volunteer_id=$_SESSION['volunteer_id'];

$sql="
SELECT events.title,events.event_date,participation.hours
FROM participation
JOIN events
ON participation.event_id=events.event_id
WHERE volunteer_id='$volunteer_id'
";

$result=$conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>My Progress</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h1>My Volunteer Progress</h1>

<nav>

<a href="dashboard.php">Dashboard</a>
<a href="events.php">Events</a>
<a href="logout.php">Logout</a>

</nav>

</header>

<section>

<?php

while($row=$result->fetch_assoc()){

?>

<div class="card">

<h3><?php echo $row['title']; ?></h3>

<p>Date: <?php echo $row['event_date']; ?></p>

<p>Volunteer Hours: <?php echo $row['hours']; ?></p>

</div>

<?php } ?>

</section>

</body>
</html>