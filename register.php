<?php
session_start();
include('connection.php');

if (isset($_SESSION['logged_in'])) {
    header('location: account.php');
    exit;
}

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Check if passwords match
    if ($password !== $confirmPassword) {
        header('location: register.php?error=Passwords do not match');
        exit;
    }

    // Check password length
    if (strlen($password) < 6) {
        header('location: register.php?error=Password must be at least 6 characters');
        exit;
    }

    // Check if the email already exists
    $stmt1 = $conn->prepare("SELECT count(*) FROM users WHERE user_email=?");
    $stmt1->bind_param('s', $email);
    $stmt1->execute();
    $stmt1->store_result();
    $stmt1->bind_result($num_rows);
    $stmt1->fetch();

    if ($num_rows != 0) {
        header('location: register.php?error=User with this email already exists');
        exit;
    } else {
        // Hash password securely
        $hashed_password = md5($password);

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (user_name, user_email, user_password) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $name, $email, $hashed_password);

        if ($stmt->execute()) {
			$user_id = $stmt->insert_id;
			 $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $name;
            $_SESSION['logged_in'] = true;
            header('location: account.php?register=You registered successfully');
            exit;
        } else {
            header('location: register.php?error=Could not create an account at the moment');
            exit;
        }
    }
}
?>





<?php include('layouts/header.php'); ?>
	
	<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Register</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="register-form" method="POST" action="register.php">
			<?php if(isset($_GET['error'])) { ?>
   <p style="color: red;"><?php echo($_GET['error']); ?></p>
     <?php } ?>
			<div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" id="register-name" name="name" placeholder="Name">
            </div>
			
            <div class="form-group">
                <label>Email</label>
                <input type="text" class="form-control" id="register-email" name="email" placeholder="Email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" id="register-password" name="password" placeholder="Password">
            </div>
			<div class="form-group">
                <label>Confirm Password</label>
                <input type="password" class="form-control" id="register-confirm-password" name="confirmPassword" placeholder="Confirm Password">
            </div>
			
			<div class="form-group">
               
                <input type="submit" class="btn" id="register-btn" name="register" value="Register">
            </div>
			
			<div class="form-group">
               
              <a id="login-url" href="login.php" class="btn">Do you have an account? Login</a>
            </div>
        </form>
    </div>
</section>
	
	
<?php include('layouts/footer.php'); ?>