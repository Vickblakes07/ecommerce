<?php
session_start(); 

if( isset($_POST['order_pay_btn'])) {
	$order_status = $_POST['order_status'];
	$order_total_price = $_POST['order_total_price'];
	
	
}

?>

<?php include('layouts/header.php'); ?>


<!-- Payment -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
   <h2 class="form-weight-bold">Payment</h2>
<hr class="mx-auto">
</div>
<div class="mx-auto container text-center">

<?php if(isset($_SESSION['total']) && $_SESSION['total'] != 0) { ?>
	
	<?php $amount = $_SESSION['total']; ?>
    <p>Total payment: $<?php echo $_SESSION['total']; ?></p>
    <!-- <input class="btn btn-primary" type="submit" value="Pay Now"/> -->
    <!-- Set up a container element for the button -->
<!--    <div id="paystack-button-container"></div>-->
	<a href="https://paystack.com/pay/lme7sl9x9u" class="btn btn-success btn-lg">
    <i class="fas fa-credit-card"></i> Pay with Paystack
</a>

<?php } else if(isset($_POST['order_status']) && $_POST['order_status'] == "not paid") { ?>
	<?php $amount = $_POST[$order_total_price]; ?>
    <p>Total payment: $<?php echo $_POST['order_total_price']; ?></p>
    <!-- <input class="btn btn-primary" type="submit" value="Pay Now"/> -->
<!--    <div id="paystack-button-container"></div>-->
	<a href="https://paystack.com/pay/lme7sl9x9u" class="btn btn-success btn-lg">
    <i class="fas fa-credit-card"></i> Pay with Paystack
</a>

<?php } else { ?>
    <p>You don't have an order</p>
<?php } ?>
    </div>
</section>







	
<?php include('layouts/footer.php'); ?>