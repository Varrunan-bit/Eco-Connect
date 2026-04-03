<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}


if ($_SESSION['role'] !== 'member') {
    header("Location: " . $_SESSION['role'] . "_page.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-box {
            max-width: 800px;
            padding: 40px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .welcome {
            color: #7494ec;
            margin-bottom: 20px;
        }
        .info-box {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            text-align: left;
        }
        .logout-btn {
            background: #dc3545;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="dashboard-box">
        <h2 class="welcome">Welcome Member, <?= htmlspecialchars($_SESSION['name']); ?>!</h2>
        
        <div class="info-box">
            <h3>Your Profile:</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['name']); ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']); ?></p>
            <p><strong>Role:</strong> <?= ucfirst($_SESSION['role']); ?></p>
        </div>
        
        <p>This is the member area. You can view your account details here.</p>
        
        <form action="logout.php" method="post">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</body>
</html>