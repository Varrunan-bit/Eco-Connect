<?php
include 'config.php';

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE events SET status='$status' WHERE id=$id");

header("Location: organiser_dashboard.php#events");
exit();
?>