<?php
include "require_login.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>
    <p>Your role is: <?php echo htmlspecialchars($_SESSION["role"]); ?></p>

    <ul>
        <li><a href="reports.php?category=performance">Performance Report</a></li>
        <li><a href="reports.php?category=behavioral">Behavioral Report</a></li>
        <li><a href="reports.php?category=traffic">Traffic Report</a></li>
        <li><a href="view_reports.php">Saved Reports</a></li>

        <?php if ($_SESSION["role"] === "super_admin"): ?>
            <li><a href="manage_users.php">Manage Users</a></li>
        <?php endif; ?>
    </ul>

    <a href="logout.php">Logout</a>
</body>
</html>
