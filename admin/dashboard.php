
<?php include('./layouts/head.php')?><?php
session_start();
require_once '../config/db.php';
require_once '../authentication/adminclass.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
$totalUsers = getTotalUsers($pdo);
$totalBlogs = getTotalBlogs($pdo);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<?php include('./layouts/head.php')?>

<body class="w3-light-grey">
  <input id="sidebar-control" type="checkbox" class="w3-hide">
  <div id="app">
      <?php include('./layouts/navbar.php')?>

  <?php include('./layouts/sidebar.php')?>

    <div class="w3-main" style="margin-top:54px">
   <h1>Welcome To Admin Dashboard</h1>


      <div class="container">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <h5 class="card-title text-info">Total Registered Users</h5>
            <p class="card-text fs-4"><?= $totalUsers ?></p>
          </div>
        </div>

        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <h5 class="card-title text-success">Total Jobs </h5>
            <p class="card-text fs-4"><?= $totalBlogs ?></p>
          </div>
        </div>

        
        

      </div>
  
    </div>
  </div>
  <script src="./assets/plugins/chartjs/Chart.min.js"></script>
  <script src="./assets/plugins/chartjs/dashboard.js"></script>
</body>

</html>



<body class="w3-light-grey">
  <input id="sidebar-control" type="checkbox" class="w3-hide">
  <div id="app">
      <?php include('./layouts/navbar.php')?>

  <?php include('./layouts/sidebar.php')?>

    <div class="w3-main" style="margin-top:54px">
   
  

    <?php
  require_once('../authentication/auth.php'); // Protect the page
  require_once('../dbCon/db.php');

try {
    $stmt = $pdo->prepare("SELECT id, name, email, role, joined_at FROM users WHERE role = 'admin'");
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Management</title>
    <link rel="stylesheet" href="../assets/css/w3pro-4.13.css">
    <link rel="stylesheet" href="../assets/css/w3-theme.css">
    <link rel="stylesheet" href="../assets/css/admin-styles.css">
</head>
<body class="w3-light-grey">
    <div class="w3-container w3-padding-32">
        <h2 class="w3-center">Admin Panel</h2>

        <div class="w3-responsive">
            <table class="w3-table-all w3-card-4 w3-hoverable">
                <thead>
                    <tr class="w3-theme">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        
                        <th>Joined At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($admins) > 0): ?>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><?= htmlspecialchars($admin['id']) ?></td>
                                <td><?= htmlspecialchars($admin['name']) ?></td>
                                <td><?= htmlspecialchars($admin['email']) ?></td>
                                <td><?= htmlspecialchars($admin['role']) ?></td>
                              




                                <td><?= htmlspecialchars($admin['joined_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="w3-center">No admin users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php include('./layouts/footer.php')?>
    </div>
  </div>
  <script src="./assets/plugins/chartjs/Chart.min.js"></script>
  <script src="./assets/plugins/chartjs/dashboard.js"></script>
</body>

</html>