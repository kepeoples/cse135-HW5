<?php
include "require_role.php";
requireRole(["super_admin", "analyst"]);
include "db.php";

$category = $_GET["category"] ?? "performance";

$labels = [];
$data = [];

if ($category == "performance") {
    $labels = ["Mon", "Tue", "Wed", "Thu", "Fri"];
    $data = [1200, 950, 1100, 870, 990];
} elseif ($category == "behavioral") {
    $labels = ["nav-login", "hero-button", "footer-link", "submit-button"];
    $data = [12, 20, 7, 5];
} else {
    $labels = ["/home", "/about", "/contact", "/reports"];
    $data = [100, 60, 25, 40];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo ucfirst($category); ?> Report</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h1><?php echo ucfirst($category); ?> Report</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <canvas id="myChart" width="800" height="300"></canvas>

    <script>
        const labels = <?php echo json_encode($labels); ?>;
        const data = <?php echo json_encode($data); ?>;

        new Chart(document.getElementById("myChart"), {
            type: "bar",
            data: {
                labels: labels,
                datasets: [{
                    label: "<?php echo ucfirst($category); ?> Data",
                    data: data
                }]
            }
        });
    </script>

    <h2>Data Table</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Item</th>
            <th>Value</th>
        </tr>
        <?php for ($i = 0; $i < count($labels); $i++): ?>
            <tr>
                <td><?php echo htmlspecialchars($labels[$i]); ?></td>
                <td><?php echo htmlspecialchars($data[$i]); ?></td>
            </tr>
        <?php endfor; ?>
    </table>

    <h2>Analyst Comment</h2>
    <form method="POST" action="save_report.php">
        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">

        <label>Report Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Comment:</label><br>
        <textarea name="analyst_comment" rows="6" cols="70" required></textarea><br><br>

        <button type="submit">Save Report</button>
    </form>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
