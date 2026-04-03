<?php include 'includes/header.php'; ?>
<?php include 'config.php'; ?>

<?php
$error = "";

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];

    $today = date('Y-m-d');

    if($date < $today){
        $error = "Event date cannot be in the past!";
    } else {
        $check = $conn->query("SELECT * FROM events WHERE title='$title'");

        if($check->num_rows > 0){
            $error = "Event with this title already exists!";
        } else {
            $sql = "INSERT INTO events (title, description, event_date, location)
                    VALUES ('$title', '$desc', '$date', '$location')";

            $conn->query($sql);

            header("Location: organiser_dashboard.php");
            exit();
        }
    }
}
?>

<h2 class="title">🌿 Create Event</h2>

<div class="form-card">

<?php if($error != ""): ?>
    <p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">

    <label>Event Title</label>
    <input type="text" name="title" placeholder="Enter event title" required>

    <label>Description</label>
    <textarea name="description" placeholder="Enter description"></textarea>

    <label>Date</label>
    <input type="date" name="date" min="<?php echo date('Y-m-d'); ?>" required>

    <label>Location</label>
    <input type="text" name="location" placeholder="Enter location">

    <button type="submit" name="submit">Create Event</button>

    <a href="organiser_dashboard.php" class="cancel-btn">Cancel</a>
</form>
</div>

<?php include 'includes/footer.php'; ?>