<?php
session_start(); // Start the session

include('connection.php');

// Check if user is already logged in
if (isset($_SESSION['logged_in'])) {
    header('location: account.php');
    exit;
}

if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']); // Hash the password with md5

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT user_id, user_name, user_email FROM users WHERE user_email = ? AND user_password = ? LIMIT 1");
    $stmt->bind_param('ss', $email, $password);

    if ($stmt->execute()) {
        $stmt->bind_result($user_id, $username, $user_email);
        $stmt->store_result();

        if ($stmt->num_rows == 1) { // Corrected num_rows usage
            $stmt->fetch();

            // Store user details in session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $username; // Corrected variable name
            $_SESSION['user_email'] = $user_email;
            $_SESSION['logged_in'] = true;

            header('location: account.php?message=logged in successfully');
            exit;
        } else {
            header('location: login.php?error=Could not verify your account');
            exit;
        }
    } else {
        header('location: login.php?error=Something went wrong');
        exit;
    }
}
?>

<?php include('layouts/header.php'); ?>
	<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Login</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="login-form" method="POST" action="login.php">
			<p style="color:red" class="text-center"><?php if(isset($_GET['error'])){echo $_GET['error'];}?></p>
            <div class="form-group">
                <label>Email</label>
                <input type="text" class="form-control" id="login-email" name="email" placeholder="Email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" id="login-password" name="password" placeholder="Password">
            </div>
			
			<div class="form-group">
               
                <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login">
            </div>
			
			<div class="form-group">
               
              <a id=register-url href="register.php" class="btn">Don't have account?Register</a>
            </div>
        </form>
    </div>
</section>
	
	
<?php include('layouts/footer.php'); ?>