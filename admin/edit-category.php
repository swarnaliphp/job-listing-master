<?php
session_start();
require_once '../dbCon/db.php';

// Redirect if not logged in or not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Validate & fetch category by ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: job-list.php?msg=invalid");
    exit;
}

$catId = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM category WHERE id = ?");
$stmt->execute([$catId]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header("Location: job-list.php?msg=notfound");
    exit;
}

// Handle Update Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);
    $vacancy = trim($_POST['vacancy']);
    $description = trim($_POST['description']);
    $status = isset($_POST['status']) ? 'Active' : 'Inactive';

    if (!empty($category_name)) {
        $updateStmt = $pdo->prepare("UPDATE category SET category_name=?, vacancy=?, description=?, status=? WHERE id=?");
        $updateStmt->execute([$category_name, $vacancy, $description, $status, $catId]);

        header("Location: job-list.php?msg=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include('./layouts/head.php'); ?>
<?php include('./layouts/navbar.php'); ?>

<body>
<?php include('./layouts/sidebar.php'); ?>

<div class="w3-main" style="margin-left:250px; margin-top:50px;">
    <div class="w3-container">
        <h3 class="w3-text-dark-grey">Edit Category</h3>

        <div class="w3-bar w3-blue w3-round w3-margin-top">
            <span class="w3-bar-item">Update Category Details</span>
        </div>

        <form method="POST" class="w3-container w3-white w3-card w3-round w3-padding w3-margin-top">
            <label class="w3-text-grey">Category Name</label>
            <input class="w3-input w3-border w3-round w3-margin-bottom" type="text" name="category_name" value="<?= htmlspecialchars($category['category_name']) ?>" required>

            <label class="w3-text-grey">Vacancy</label>
            <input class="w3-input w3-border w3-round w3-margin-bottom" type="text" name="vacancy" value="<?= htmlspecialchars($category['vacancy']) ?>" required>

            <label class="w3-text-grey">Description</label>
            <input class="w3-input w3-border w3-round w3-margin-bottom" type="text" name="description" value="<?= htmlspecialchars($category['description']) ?>" required>

            <label>
                <input class="w3-check" type="checkbox" name="status" value="Active" <?= $category['status'] === 'Active' ? 'checked' : '' ?>> Active
            </label>

            <button type="submit" class="w3-button w3-green w3-round w3-right">Update Category</button>
            <a href="job-list.php" class="w3-button w3-grey w3-round w3-left">Back</a>
            <div style="clear: both;"></div>
        </form>
    </div>
</div>

<?php include('./layouts/footer.php'); ?>
</body>
</html>
