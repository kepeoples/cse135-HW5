<?php
include "require_role.php";
requireRole(["super_admin", "analyst", "viewer"]);
include "db.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $conn->prepare("
    SELECT reports.title, reports.category, saved_reports.report_html
    FROM saved_reports
    JOIN reports ON saved_reports.report_id = reports.id
    WHERE saved_reports.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "Report not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Export Report</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($row["title"]); ?></h1>
    <p><strong>Category:</strong> <?php echo htmlspecialchars($row["category"]); ?></p>
    <div>
        <?php echo $row["report_html"]; ?>
    </div>
</body>
</html>
