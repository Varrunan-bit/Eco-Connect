<?php
session_start();

if(!isset($_SESSION['volunteer_id'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Volunteer Dashboard</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

<h1>Welcome <?php echo $_SESSION['name']; ?> 🌿</h1>

<nav>

<a href="dashboard.php">Dashboard</a>
<a href="events.php">Events</a>
<a href="progress.php">My Progress</a>
<a href="profile.php">Profile</a>
<a href="logout.php">Logout</a>

</nav>

</header>

<section>

<h2>Your Volunteer Portal</h2>

<div class="dashboard-links">

<a href="events.php">🌱 View Events</a>
<a href="progress.php">📊 Track Progress</a>
<a href="profile.php">👤 Profile</a>

</div>

</section>

</body>
</html>