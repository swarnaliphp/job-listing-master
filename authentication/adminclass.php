<?php
function getTotalUsers($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
    return $stmt->fetchColumn();
}

function getTotalBlogs($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM category");
    return $stmt->fetchColumn();
}
?>