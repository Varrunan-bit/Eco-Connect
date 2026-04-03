<?php
session_start();
include("config/db.php");

$result=$conn->query("SELECT * FROM events");
?>

<!DOCTYPE html>
<html>

<head>

<title>Green Events</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h1>Available Green Initiatives</h1>

<nav>

<a href="dashboard.php">Dashboard</a>
<a href="progress.php">Progress</a>
<a href="logout.php">Logout</a>

</nav>

</header>

<section>

<?php

while($row=$result->fetch_assoc()){

?>

<div class="card">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['description']; ?></p>

<p><strong>Date:</strong> <?php echo $row['event_date']; ?></p>

<p><strong>Location:</strong> <?php echo $row['location']; ?></p>

<a href="join_event.php?id=<?php echo $row['event_id']; ?>">
<button>Join Event</button>
</a>

</div>

<?php } ?>

</section>

</body>
</html>