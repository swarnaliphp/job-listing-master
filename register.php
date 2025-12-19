 <?php
require_once 'config/db.php';
require_once 'authentication/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = md5($_POST['password']);
    $skill = trim($_POST['skill']);
    $role     = $_POST['role'];                  

    // Check if user already exists
    $existing = getUserByEmail($pdo, $email);

    if ($existing) {
        echo "Email already registered.";
    } else {
        $result = registerUser($pdo, $name, $email, $password, $skill, $role);
        
    }
}
?>
<?php include ('layouts/head.php'); ?>
<?php include ('layouts/navbar.php'); ?>

<!-- start banner Area -->
			<section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Registration				
							</h1>	
							<p class="text-white link-nav"><a href="index.php">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="register.php">Registration</a></p>
              <!-- Main Content-->
   <div class="container mt-5 mb-5" style="max-width: 700px; ">
  <form method="POST" class="border p-4 rounded shadow-sm bg-light">
   <div class="row d-flex justify-content-center">
		<div class="col-md-6 pb-40 header-text">
			<h1>Register</h1>
        </div>
   </div>

    <div class="mb-3 text-left">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" required>
    </div>

    <div class="mb-3 text-left">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
    </div>

    <div class="mb-3 text-left">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" placeholder="Choose a password" required>
    </div>
    
    <div class="mb-3 text-left">
      <label for="skill" class="form-label">Skills</label>
      <input type="text" name="skill" id="skill" class="form-control" placeholder="Choose a skill">
    </div>
     <div class="mb-3 text-left">
      <label for="role" class="form-label">Select Role</label>
      <select name="role" id="role" class="form-select" required>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <div class="d-grid mt-3 text-center justify-content-center">
      <button type="submit" class="btn btn-primary">Register</button>
    </div>

    <p class="mt-3 text-center">
      Already have an account?
      <a href="login.php" class="text-decoration-none text-primary">Login here</a>
    </p>
  </form>
</div>

<!-- End -->
						</div>		
          </div>
        </div>
      </section>
			<!-- End banner Area -->


   


<?php include ('layouts/footer.php'); ?>
