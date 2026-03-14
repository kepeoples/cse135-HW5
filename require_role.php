<?php
include "require_login.php";

function requireRole($roles) {
    if (!in_array($_SESSION["role"], $roles)) {
        http_response_code(403);
        echo "<h1>403 Forbidden</h1>";
        echo "<p>You do not have permission to access this page.</p>";
        exit();
    }
}
?>
