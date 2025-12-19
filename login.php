<?php
session_start();
require_once './config/db.php';
require_once './authentication/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $user = getUserByEmailAndPassword($pdo, $email, $pass);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['name'];

        if ($user['role'] === 'user') {
            header("Location: index.php");
        } else {
            header("Location: ../job-portal/admin/dashboard.php");
        }
        exit;
    } else {
        echo "Invalid credentials.";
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
								Login				
							</h1>	
							<p class="text-white link-nav"><a href="index.php">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="login.php"> Login</a></p>
                            <div class="container mt-5">
    <main class="mb-4">
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                   
                    <div class="my-5">
                        
                        <!-- Fixed form: sends data to PHP using POST -->
                        <form method="POST" action="" class="border p-4 rounded shadow-sm bg-light">
                            
                            <!-- Email Field -->
                            <div class="form-floating text-left">
                                <label for="email">Email</label>
                                <input class="form-control" id="email" type="email" name="email" required />
                                
                                
                            </div>
                            
                            <br />
                            
                            <!-- Password Field -->
                            <div class="form-floating text-left">
                                <label for="password">Password</label>
                                <input class="form-control" id="password" type="password" name="password" required />
                                
                            </div>
                            
                            <br />
                            
                            <!-- Submit Button -->
                             <div class="d-grid mt-3 text-center">
                            <button class="btn btn-primary text-uppercase" id="submitButton" type="submit">Login</button>
                              <p class="mt-3 text-center">Don't have an account? <a href="register.php" class="text-decoration-none text-primary">Register Here</a></p>
                            </div> 
                      
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

 



<?php include ('layouts/footer.php'); ?>