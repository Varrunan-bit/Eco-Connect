<?php include 'includes/header.php'; ?>
<?php include 'config.php'; ?>

<div class="banner">
    <h2>🌱 Organiser Dashboard</h2>
    <p>Manage your campus sustainability events</p>
</div>

<a href="create_event.php" class="btn">+ Create Event</a>

<!-- SEARCH BAR -->
<form method="GET" action="#events" class="search-bar">
    <input 
        type="text" 
        name="search" 
        placeholder="Search events..." 
        value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"
    >
    <button type="submit">Search</button>

    <a href="organiser_dashboard.php" class="clear-btn">Clear</a>
</form>

<?php
// SEARCH LOGIC (ONLY CURRENT EVENTS)
if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = $_GET['search'];

    $result = $conn->query("
        SELECT * FROM events 
        WHERE status='Pending'
        AND (
            title LIKE '%$search%' 
            OR description LIKE '%$search%' 
            OR location LIKE '%$search%'
        )
    ");
} else {
    $result = $conn->query("SELECT * FROM events WHERE status='Pending'");
}

// STATS 
$total = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'];
$completed = $conn->query("SELECT COUNT(*) as count FROM events WHERE status='Completed'")->fetch_assoc()['count'];
$failed = $conn->query("SELECT COUNT(*) as count FROM events WHERE status='Failed'")->fetch_assoc()['count'];
?>

<!-- STATS UI -->
<div class="stats">
    <div class="stat-card total">
        <h3 class="count"><?php echo $total; ?></h3>
        <p>📊 Total Events</p>
    </div>

    <div class="stat-card completed">
        <h3 class="count"><?php echo $completed; ?></h3>
        <p>✅ Completed</p>
    </div>

    <div class="stat-card failed">
        <h3 class="count"><?php echo $failed; ?></h3>
        <p>❌ Failed</p>
    </div>
</div>

<?php
// EVENTS START
echo "<div id='events'>";

while($row = $result->fetch_assoc()) {

    echo "<div class='card'>";
    echo "<h3>{$row['title']}</h3>";

    echo "<p class='status {$row['status']}'><strong>Status:</strong> {$row['status']}</p>";

    echo "<p><strong>Date:</strong> {$row['event_date']}</p>";
    echo "<p><strong>Location:</strong> {$row['location']}</p>";
    echo "<p>{$row['description']}</p>";

    echo "
    <div class='status-actions'>
        <a href='update_status.php?id={$row['id']}&status=Completed#events'>✅ Complete</a> 
        <a href='update_status.php?id={$row['id']}&status=Failed#events'>❌ Fail</a>
    </div>
    ";

    echo "<strong>Participants:</strong><br>";

    $event_id = $row['id'];
    $participants = $conn->query("SELECT * FROM participants WHERE event_id=$event_id");

    while($p = $participants->fetch_assoc()) {
        echo "{$p['name']} 
        <a href='delete_participant.php?id={$p['id']}#events' style='color:red;'>[x]</a><br>";
    }

    echo "<form method='POST' action='add_participant.php'>";
    echo "<input type='hidden' name='event_id' value='{$row['id']}'>";
    echo "<input type='text' name='name' placeholder='Participant name' required>";
    echo "<button type='submit' name='add'>Add</button>";
    echo "</form>";

    echo "<br>";
    echo "<a href='edit_event.php?id={$row['id']}'>Edit</a> ";
    echo "<a href='delete_event.php?id={$row['id']}#events' onclick='return confirm(\"Delete this event?\")'>Delete</a>";

    echo "</div>";
}

echo "</div>";
?>

<?php include 'includes/footer.php'; ?>