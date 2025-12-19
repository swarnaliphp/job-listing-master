<?php
session_start();
require_once '../dbCon/db.php';

// Redirect if not logged in or not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle form submission (Add Category)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);
    $status = isset($_POST['status']) ? 'Active' : 'Inactive';

    if (!empty($category_name)) {
        $stmt = $pdo->prepare("INSERT INTO category (category_name, status, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$category_name, $status]);
        header("Location: job-list.php"); // reload after insert
        exit;
    }
}

// Fetch all categories
$stmt = $pdo->query("SELECT * FROM category ORDER BY id ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<?php include('./layouts/head.php'); ?>

<?php include('./layouts/navbar.php'); ?>

<link rel="stylesheet" href=".assets/job-post.css">
<body>
    <?php include('./layouts/sidebar.php'); ?>
<div class="w3-main" style="margin-left:250px; margin-top:50px;">
    <div class="w3-container">
        <h3 class="w3-text-dark-grey">Category Management</h3>

<!-- Add Category Form -->
<div class="w3-bar w3-blue w3-round w3-margin-top">
            <span class="w3-bar-item">Add New Category</span>
        </div>
        <form method="POST" class="w3-container w3-white w3-card w3-round w3-padding w3-margin-top">
            <input class="w3-input w3-border w3-round w3-margin-bottom" type="text" name="category_name" placeholder="Category Name" required>
             <input class="w3-input w3-border w3-round w3-margin-bottom" type="text" name="vacancy" placeholder="Vacancy" required>
              <input class="w3-input w3-border w3-round w3-margin-bottom" type="text" name="description" placeholder="Description" required>
            
            <label>
                <input class="w3-check" type="checkbox" name="status" value="Active"> Active
            </label>
            
            <button type="submit" class="w3-button w3-green w3-round w3-right">Add Category</button>
            <div style="clear: both;"></div>
        </form>


        <!-- Categories List Table -->
        <div class="w3-white w3-round w3-margin-top w3-card">
            <header class="w3-padding w3-border-bottom w3-large">Categories List</header>
            <div class="w3-responsive">
                <table class="w3-table w3-bordered w3-striped w3-hoverable">
                    <thead>
                        <tr class="w3-light-grey">
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Vacancy</th>
                            <th>description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($categories): ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?= $cat['id'] ?></td>
                                <td><?= htmlspecialchars($cat['category_name']) ?></td>
                                <td><?= htmlspecialchars($cat['vacancy']) ?></td>
                                <td><?= htmlspecialchars($cat['description']) ?></td>
                                <td>
                                    <?php if ($cat['status'] === 'Active'): ?>
                                        <span class="w3-tag w3-green w3-round">Active</span>
                                    <?php else: ?>
                                        <span class="w3-tag w3-red w3-round">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $cat['created_at'] ?></td>
                                <td>
                                    <a href="edit-category.php?id=<?= $cat['id'] ?>" class="w3-button w3-small w3-orange w3-round">Edit</a>
                                    <a href="delete-category.php?id=<?= $cat['id'] ?>" class="w3-button w3-small w3-red w3-round" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="w3-center w3-text-red">No categories found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('./layouts/footer.php'); ?>
</body>
</html>