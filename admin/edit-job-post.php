<?php
session_start();
require_once '../dbCon/db.php';

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ensure job id is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: job-post.php");
    exit;
}

$job_id = intval($_GET['id']);

// Fetch categories
$stmt = $pdo->query("SELECT id, category_name FROM category ORDER BY category_name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch job data
$stmt = $pdo->prepare("SELECT * FROM job_post WHERE id = ?");
$stmt->execute([$job_id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    die("Job not found!");
}

// Handle form update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title          = $_POST['title'] ?? '';
    $city           = $_POST['city'] ?? '';
    $job_type       = $_POST['job_type'] ?? '';
    $salary         = $_POST['salary'] ?? '';
    $description    = $_POST['description'] ?? '';
    $responsibility = $_POST['responsibility'] ?? '';
    $qualification  = $_POST['qualification'] ?? '';
    $post_date      = $_POST['post_date'] ?? date('Y-m-d');
    $vacancy        = $_POST['vacancy'] ?? 0;
    $company_details= $_POST['company_details'] ?? '';
    $category_id    = $_POST['category_id'] ?? '';

    // Handle image update
    $image = $job['image']; // keep old image by default
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    $stmt = $pdo->prepare("UPDATE job_post SET 
        title=?, image=?, city=?, job_type=?, salary=?, description=?, responsibility=?, qualification=?, post_date=?, vacancy=?, company_details=?, category_id=? 
        WHERE id=?");

    $stmt->execute([$title, $image, $city, $job_type, $salary, $description, $responsibility, $qualification, $post_date, $vacancy, $company_details, $category_id, $job_id]);

    header("Location: job-post.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include('./layouts/head.php') ?>
   <?php include('./layouts/sidebar.php') ?>
  <link rel="stylesheet" href="./assets/css/edit.css">
</head>
<body class="w3-light-grey">
<?php include('./layouts/navbar.php') ?>

<div class="w3-main" style="margin-left:250px; margin-top:60px; padding:20px;">

  <div class="card shadow-sm mb-4">
    <div class="card-header bg-warning text-dark">Edit Job Post</div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">

          <div class="col-md-12">
            <label class="form-label">Job Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($job['title']) ?>" required>
          </div>

          <div class="col-md-12">
            <label class="form-label">Job Image</label><br>
            <?php if ($job['image']): ?>
              <img src="uploads/<?= htmlspecialchars($job['image']) ?>" width="80" height="80"><br>
            <?php endif; ?>
            <input type="file" name="image" class="form-control mt-2">
          </div>

          <div class="col-md-6">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($job['city']) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Job Type</label>
            <input type="text" name="job_type" class="form-control" value="<?= htmlspecialchars($job['job_type']) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Salary</label>
            <input type="number" name="salary" class="form-control" value="<?= htmlspecialchars($job['salary']) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Post Date</label>
            <input type="date" name="post_date" class="form-control" value="<?= htmlspecialchars($job['post_date']) ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($job['description']) ?></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Responsibility</label>
            <textarea name="responsibility" class="form-control" rows="3"><?= htmlspecialchars($job['responsibility']) ?></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Qualification</label>
            <input type="text" name="qualification" class="form-control" value="<?= htmlspecialchars($job['qualification']) ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label">Vacancy</label>
            <input type="number" name="vacancy" class="form-control" value="<?= htmlspecialchars($job['vacancy']) ?>" required>
          </div>

          <div class="col-md-12">
            <label class="form-label">Company Details</label>
            <textarea name="company_details" class="form-control" rows="3"><?= htmlspecialchars($job['company_details']) ?></textarea>
          </div>

          <div class="col-md-12">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control" required>
              <option value="">-- Select Category --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $job['category_id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['category_name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 text-end">
            <button type="submit" class="btn btn-warning">
              <i class="bi bi-pencil-square"></i> Update Job
            </button>
            <a href="job-post.php" class="btn btn-secondary">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>

</div>

<?php include('./layouts/footer.php'); ?>
</body>
</html>
