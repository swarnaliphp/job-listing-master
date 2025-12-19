<?php 
function getAllJobs($pdo) {
    $stmt = $pdo->query("
        SELECT category.*, users.name AS author_name 
        FROM category
        JOIN users ON category.id = users.id 
        ORDER BY category.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>