<?php
include "require_role.php";
requireRole(["super_admin"]);
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $role = $_POST["role"];
    $allowed_sections = trim($_POST["allowed_sections"]);

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role, allowed_sections) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $hash, $role, $allowed_sections);

    if ($stmt->execute()) {
        $message = "User created successfully.";
    } else {
        $message = "Error creating user.";
    }
}

$result = $conn->query("SELECT id, username, role, allowed_sections FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
</head>
<body>
    <h1>Manage Users</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <h2>Create User</h2>
    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="text" name="password" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="super_admin">super_admin</option>
            <option value="analyst">analyst</option>
            <option value="viewer">viewer</option>
        </select><br><br>

        <label>Allowed Sections (optional):</label><br>
        <input type="text" name="allowed_sections" placeholder="performance,behavioral,traffic"><br><br>

        <button type="submit">Create User</button>
    </form>

    <h2>All Users</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Allowed Sections</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["username"]); ?></td>
                <td><?php echo htmlspecialchars($row["role"]); ?></td>
                <td><?php echo htmlspecialchars($row["allowed_sections"]); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>


