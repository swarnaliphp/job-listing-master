<?php
session_start();
require_once '../dbCon/db.php';

// Only admin can view this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle new job form submission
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

    // File upload (optional)
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    $stmt = $pdo->prepare("INSERT INTO job_post 
        (title, image, city, job_type, salary, description, responsibility, qualification, post_date, vacancy, company_details, category_id) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([$title, $image, $city, $job_type, $salary, $description, $responsibility, $qualification, $post_date, $vacancy, $company_details, $category_id]);
    header("Location: job-post.php");
    exit;
}

// Fetch categories for dropdown
$stmt = $pdo->query("SELECT id, category_name FROM category ORDER BY category_name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all jobs with category name
$stmt = $pdo->query("
    SELECT job_post.*, category.category_name AS category_name
    FROM job_post
    LEFT JOIN category ON job_post.category_id = category.id
    ORDER BY job_post.post_date ASC
");
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
 
<head>
 
<?php include('./layouts/head.php') ?>
<?php include('./layouts/navbar.php') ?>
<link rel="stylesheet" href="./assets/css/job-post.css">

</head>

<body >

    <!-- MAIN CONTENT AREA -->
 
   <div class= "container">
     <?php include('./layouts/sidebar.php'); ?> 
   </div>
   
   <div class="w3-container">
   <div class="w3-main" style="margin-left:250px; margin-top:50px;">
     

      <!-- Add Job Form -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">Add New Job</div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

              <!-- Job Title -->
              <div class="col-md-12">
                <label class="form-label">Job Title</label>
                <input type="text" name="title" class="form-control" placeholder="Job Title" required>
              </div>

              <!-- Image Upload -->
              <div class="col-md-12">
                <label class="form-label">Job Image</label>
                <input type="file" name="image" class="form-control">
              </div>

              <!-- City -->
              <div class="col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" placeholder="City" required>
              </div>

              <!-- Job Type -->
              <div class="col-md-6">
                <label class="form-label">Job Type</label>
                <input type="text" name="job_type" class="form-control" placeholder="e.g. Full-time" required>
              </div>

              <!-- Salary -->
              <div class="col-md-6">
                <label class="form-label">Salary</label>
                <input type="number" name="salary" class="form-control" placeholder="Salary" required>
              </div>

              <!-- Post Date -->
              <div class="col-md-6">
                <label class="form-label">Post Date</label>
                <input type="date" name="post_date" class="form-control">
              </div>

              <!-- Description -->
              <div class="col-md-6">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Job Description"></textarea>
              </div>

              <!-- Responsibility -->
              <div class="col-md-6">
                <label class="form-label">Responsibility</label>
                <textarea name="responsibility" class="form-control" rows="3" placeholder="Job Responsibility"></textarea>
              </div>

              <!-- Qualification -->
              <div class="col-md-6">
                <label class="form-label">Qualification</label>
                <input type="text" name="qualification" class="form-control" placeholder="Required Qualification">
              </div>

              <!-- Vacancy -->
              <div class="col-md-6">
                <label class="form-label">Vacancy</label>
                <input type="number" name="vacancy" class="form-control" placeholder="Number of Vacancies" required>
              </div>

              <!-- Company Details -->
              <div class="col-md-12">
                <label class="form-label">Company Details</label>
                <textarea name="company_details" class="form-control" rows="3" placeholder="Company Details"></textarea>
              </div>

              <!-- Category Dropdown -->
              <div class="col-md-12">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                  <option value="">-- Select Category --</option>
                  <?php foreach ($categories as $cat): ?>
                   <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                <?php endforeach; ?>
                </select>
              </div>

              <!-- Submit Button -->
              <div class="col-12 text-end">
                <button type="submit" name="add_job" class="btn btn-success">
                  <i class="bi bi-plus-circle"></i> Add Job
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
 
                            
      <!-- Job List Table -->
      <div >
       
            <table class="table table-bordered table-hover">
              <thead class="table-dark">
                <tr>
                  <th>Sl. No</th>
                  <th>Title</th>
                  <th>Image</th>
                  <th>City</th>
                  <th>Job Type</th>
                  <th>Salary</th>
                  <th>Description</th>
                  <th>Responsibility</th>
                  <th>Qualification</th>
                  <th>Post Date</th>
                  <th>Vacancy</th>
                  <th>Company Details</th>
                  <th>Category ID</th>
                  <th colspan="2" class="text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($jobs) > 0): ?>
                  <?php foreach ($jobs as $index => $job): ?>
                    <tr>
                      <td><?= $index + 1 ?></td>
                      <td><?= htmlspecialchars($job['title']) ?></td>
                      <td>
                        <?php if (!empty($job['image'])): ?>
                          <img src="uploads/<?= htmlspecialchars($job['image']) ?>" alt="Job Image" width="60" height="60">
                        <?php else: ?>
                          No Image
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($job['city']) ?></td>
                      <td><?= htmlspecialchars($job['job_type']) ?></td>
                      <td><?= htmlspecialchars($job['salary']) ?></td>
                      <td><?= substr(htmlspecialchars($job['description']), 0, 50) ?>...</td>
                      <td><?= substr(htmlspecialchars($job['responsibility']), 0, 50) ?>...</td>
                      <td><?= htmlspecialchars($job['qualification']) ?></td>
                      <td><?= htmlspecialchars($job['post_date']) ?></td>
                      <td><?= htmlspecialchars($job['vacancy']) ?></td>
                      <td><?= htmlspecialchars($job['company_details']) ?></td>
                     <td><?= htmlspecialchars($job['category_name'] ?? 'Uncategorized') ?></td>

                      <td class="text-center">
                        <a href="edit-job-post.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                      </td>
                      <td class="text-center">
                        <a href="delete-job-post.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-primary"
                          onclick="return confirm('Are you sure to delete this job?')">Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="15" class="text-center">No jobs found</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
        
                </div>         
               
          
    <!-- END MAIN -->



  <?php include('./layouts/footer.php'); ?>
</body>
</html>
