<?php

session_start();
include('connection.php');

if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit;
}

if (isset($_GET['logout'])) {
    unset($_SESSION['logged_in']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
    header('location: login.php');
    exit;
}

if (isset($_POST['change_password'])) {
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $user_email = $_SESSION['user_email'];

    if ($password !== $confirmPassword) {
        header('location: account.php?error=passwords dont match');
        exit;
    } elseif (strlen($password) < 6) {
        header('location: account.php?error=password must be at least 6 characters');
        exit;
    } else {
        $hashed_password = md5($password); // Using md5 (not recommended)
        $stmt = $conn->prepare("UPDATE users SET user_password=? WHERE user_email=?");
        $stmt->bind_param('ss', $hashed_password, $user_email);

        if ($stmt->execute()) {
            header('location: account.php?message=password has been updated successfully');
            exit;
        } else {
            header('location: account.php?error=could not update password');
            exit;
        }
    }
}

$orders = [];

if (isset($_SESSION['logged_in']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=?");
    $stmt->bind_param('i', $user_id);
    if ($stmt->execute()) {
        $orders = $stmt->get_result();
    }
}
?>



     <?php include('layouts/header.php'); ?> 
	
	<section class="my-5 py-5">
        <div class="row container mx-auto">
            <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12">
                <h3 class="font-weight-bold">Account Info</h3>
                <hr class="mx-auto">
                <div class="account-info">
                    <p>Name: <span><?php if(isset($_SESSION['user_name'])){echo $_SESSION['user_name'];} ?></span></p>
                    <p>Email: <span><?php if(isset($_SESSION['user_email'])) {echo $_SESSION['user_email'];} ?></span></p>
                    <p><a href="#orders" id="order-btn">Your orders</a></p>
                    <p><a href="account.php?logout=1" id="logout-btn">Logout</a></p>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12">
                <form id="account-form" method="POST" action="account.php">
					<p class="text-center" style="color: red"><?php if(isset($_GET['error'])){ echo $_GET['error'];}?></p>
					<p class="text-center" style="color: green"><?php if(isset($_GET['message'])){ echo $_GET['message'];}?></p>
                    <h3>Change Password</h3>
                    <hr class="mx-auto">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" id="account-password" name="password" placeholder="Enter new password" required/>
                    </div>
					<label>Confirm Password</label>
                        <input type="password" class="form-control" id="account-password-confirm" name="confirmPassword" placeholder="Enter new password" required/>
			            <input type="submit" value="Change Password" name="change_password" class="btn" id="change-pass-btn"/>		 
					
                </form>
				

            </div>
        </div>
		
		
</section>
	
	
	
		
    <section id="orders" class="orders container my-5 py-3">
    <div class="container mt-2">
        <h2 class="font-weight-bold text-center">Your Orders</h2>
        <hr class="mx-auto">
    </div>

    <table class="mt-5 pt-5">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Order Cost</th>
                <th>Order Status</th>
                <th>Order Date</th>
                <th>Order Details</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders && $orders->num_rows > 0) { ?>
                <?php while ($row = $orders->fetch_assoc()) { ?>
                    <tr>
                        <td><span><?php echo htmlspecialchars($row['order_id']); ?></span></td>
                        <td><span><?php echo htmlspecialchars($row['order_cost']); ?></span></td>
                        <td><span><?php echo htmlspecialchars($row['order_status']); ?></span></td>
                        <td><span><?php echo htmlspecialchars($row['order_date']); ?></span></td>
                        <td>
                            <form action="order_details.php" method="GET">
								<input type="hidden" name="order_status" value="<?php echo ($row['order_status']); ?>">
                                <input type="hidden" name="order_id" value="<?php echo ($row['order_id']); ?>">
                                <input class="btn order-details-btn" name="order_details_btn" type="submit" value="Details">
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No orders found.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>
	
	
     <?php include('layouts/footer.php'); ?>
	
	
	
	