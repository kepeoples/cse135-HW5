<?php
include "require_role.php";
requireRole(["super_admin", "analyst"]);
include "db.php";

$title = trim($_POST["title"]);
$category = trim($_POST["category"]);
$analyst_comment = trim($_POST["analyst_comment"]);
$created_by = $_SESSION["user_id"];

$stmt = $conn->prepare("INSERT INTO reports (title, category, analyst_comment, created_by) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $title, $category, $analyst_comment, $created_by);
$stmt->execute();

$report_id = $stmt->insert_id;

$report_html = "
<p><strong>Analyst Comment:</strong> " . nl2br(htmlspecialchars($analyst_comment)) . "</p>
";

$stmt2 = $conn->prepare("INSERT INTO saved_reports (report_id, report_html) VALUES (?, ?)");
$stmt2->bind_param("is", $report_id, $report_html);
$stmt2->execute();

header("Location: view_reports.php");
exit();
?>
