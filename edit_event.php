<?php include 'includes/header.php'; ?>
<?php include 'config.php'; ?>

<?php

$error = "";
$id = $_GET['id'];

$result = $conn->query("SELECT * FROM events WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];

    $today = date('Y-m-d');

    if($date < $today){
        $error = "Event date cannot be in the past!";
    } else {

        // check duplicate BUT exclude current event
        $check = $conn->query("SELECT * FROM events WHERE title='$title' AND id != $id");

        if($check->num_rows > 0){
            $error = "Event with this title already exists!";
        } else {

            $conn->query("
                UPDATE events 
                SET title='$title', description='$desc', event_date='$date', location='$location'
                WHERE id=$id
            ");

            header("Location: organiser_dashboard.php");
            exit();
        }
    }
}
?>

<h2 class="title">✏️ Edit Event</h2>

<?php if($error != ""): ?>
    <p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<div class="form-card">
<form method="POST">
    <input type="text" name="title" value="<?php echo $row['title']; ?>" required>

    <textarea name="description" placeholder="Description"><?php echo $row['description']; ?></textarea>

    <input type="date" name="date" value="<?php echo $row['event_date']; ?>" required>

    <input type="text" name="location" value="<?php echo $row['location']; ?>" placeholder="Location">

    <button type="submit" name="update">Update Event</button>

    <a href="organiser_dashboard.php" class="cancel-btn">Cancel</a>
</form>
</div>

<?php include 'includes/footer.php'; ?>