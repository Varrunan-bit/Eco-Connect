<?php
session_start();
include("config/db.php");

$event_id=$_GET['id'];
$volunteer_id=$_SESSION['volunteer_id'];

$sql="INSERT INTO participation(volunteer_id,event_id)
VALUES('$volunteer_id','$event_id')";

$conn->query($sql);

header("Location: progress.php");
?>