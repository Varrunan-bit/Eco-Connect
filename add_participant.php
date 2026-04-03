<?php
include 'config.php';

if(isset($_POST['add'])){
    $event_id = $_POST['event_id'];
    $name = $_POST['name'];

    $conn->query("INSERT INTO participants (event_id, name) VALUES ('$event_id', '$name')");

    header("Location: organiser_dashboard.php#events");
exit();

}
?>