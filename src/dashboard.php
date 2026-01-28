<?php
require 'session.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bikini Bottom</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            width: 500px;
        }
        .welcome-text {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="auth-container dashboard-container">
        <h2>Employee Dashboard</h2>
        
        <div class="dashboard-header">
            <p>Welcome aboard, captain!</p>
            <p class="welcome-text">
                User: <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong>
            </p>
        </div>
        
        <form action="logout.php" method="POST">
             <button type="submit" class="btn" style="background-color: #D80000; border-color: #333;">Clock Out (Logout)</button>
        </form>
    </div>
</body>
</html>
