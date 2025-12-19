<?php
require '../dbCon/db.php'; // adjust path to your DB connection

if (isset($_GET['id'])) {
    $jobId = intval($_GET['id']);

    try {
        $stmt = $pdo->prepare("DELETE FROM job_post WHERE id = :id");
        $stmt->bindParam(':id', $jobId, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect back to job list
        header("Location: job-post.php?msg=deleted");
        exit();
    } catch (PDOException $e) {
        die("Error deleting job: " . $e->getMessage());
    }
} else {
    // If no id is provided
    header("Location: job-post.php?msg=invalid");
    exit();
}
?>