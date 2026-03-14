<?php
include "require_role.php";
requireRole(["super_admin", "analyst", "viewer"]);
include "db.php";

$result = $conn->query("
    SELECT saved_reports.id AS saved_id, reports.title, reports.category, saved_reports.report_html, saved_reports.created_at
    FROM saved_reports
    JOIN reports ON saved_reports.report_id = reports.id
    ORDER BY saved_reports.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Saved Reports</title>
</head>
<body>
    <h1>Saved Reports</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <?php while ($row = $result->fetch_assoc()): ?>
        <hr>
        <h2><?php echo htmlspecialchars($row["title"]); ?></h2>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($row["category"]); ?></p>
        <p><strong>Created:</strong> <?php echo htmlspecialchars($row["created_at"]); ?></p>

        <div>
            <?php echo $row["report_html"]; ?>
        </div>

        <p>
            <a href="export_report.php?id=<?php echo $row["saved_id"]; ?>">Export Report</a>
        </p>
    <?php endwhile; ?>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
