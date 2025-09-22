<?php include('layouts/header.php'); ?>
	
	<section id="home">
	   <div class="container">
		  <h5>NEW ARRIVALS</h5>
		   <h1><span>Best Prices</span> This Season</h1>
		   <p>Eshop offers the best products for the most affordable prices</p>
		   <button>Shop now</button>
		</div>
	
	</section>

<section id="brand" class="container-fluid">
    <div class="row">
        <img class="img-fluid col-lg-2 col-md-4 col-sm-8" src="assets/imgs/chocolat/burberry-logo-png_seeklogo-472561.png"/>
        <img class="img-fluid col-lg-2 col-md-4 col-sm-8" src="assets/imgs/nike-e1548437447478.jpg"/>
        <img class="img-fluid col-lg-2 col-md-4 col-sm-8" src="assets/imgs/chocolat/Gucci-Logo.wine.svg"/>
        <img class="img-fluid col-lg-2 col-md-4 col-sm-8" src="assets/imgs/Louis-Vuitton-Logo-SVG-desktop.jpg"/>
	  <img class="img-fluid col-lg-2 col-md-4 col-sm-8" src="assets/imgs/chocolat/ede876838fea33f3023070c103a055edf6ed65a0-1140x620.webp"/>
		 <img class="img-fluid col-lg-2 col-md-4 col-sm-8" src="assets/imgs/chocolat/ede876838fea33f3023070c103a055edf6ed65a0-1140x620.webp"/>
    </div>
</section>
	
	<section id="new" class="w-100">
        <div class="row p-0 m-0">

            <!-- One -->
            <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
                <img class="img-fluid" src="assets/imgs/post-item5.jpg" alt="Shoe Image">
                <div class="details">
                    <h2>Awesome Jacket</h2>
                    <button class="text-uppercase">Shop Now</button>
                </div>
            </div>

            <!-- Two -->
            <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
                <img class="img-fluid" src="assets/imgs/post-item7.jpg" alt="Shoe Image">
                <div class="details">
                    <h2>50% OFF</h2>
                    <button class="text-uppercase">Shop Now</button>
                </div>
            </div>

            <!-- Three -->
            <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
                <img class="img-fluid" src="assets/imgs/post-item6.jpg" alt="Shoe Image">
                <div class="details">
                    <h2>Extremely Awesome Shoes</h2>
                    <button class="text-uppercase">Shop Now</button>
                </div>
            </div>

        </div>
    </section>
	
	<section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Our Featured Products</h3>
            <hr>
            <p>Here you can check out our featured products</p>
        </div>
        <div class="row mx-auto container-fluid">
			
    <?php include('server/get_featured_products.php'); ?>
   
   
    <?php while($row = $featured_products->fetch_assoc()){ ?>


            <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" />
				<div class="start">
				<i class="fas fa-star"></i>
				<i class="fas fa-star"></i>
				<i class="fas fa-star"></i>
				<i class="fas fa-star"></i>
				<i class="fas fa-star"></i> 
				</div>
                <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
               <a href="<?php echo "single.php?product_id=". $row['product_id']; ?>"><button class="buy-btn">Buy Now</button></a> 
            </div>
   <?php } ?>


        </div>
    </section>
	


    <!-- Banner -->
    <section id="banner" class="my-5">
        <div class="container">
            <h4>MID SEASON SALE</h4>
            <h1>Autumn Collection <br> UP to 30% OFF</h1>
            <button class="text-uppercase">shop now</button>
        </div>
    </section>
	
	<section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Dresses & coats</h3>
            <hr>
            <p>Here you can check out our amazing clothes</p>
        </div>
        <div class="row mx-auto container-fluid">
		<?php include('server/get_coats.php'); ?>
<?php while($row = $coats_products->fetch_assoc()){ ?>
    <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" />
        <div class="start">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i> 
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single.php?product_id=" . $row['product_id']; ?>">
            <button class="buy-btn">Buy Now</button>
        </a>
    </div>
<?php } ?>

        </div>
    </section>
	
	<section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Our Featured Products</h3>
            <hr>
            <p>Here you can check out our shades</p>
        </div>
        <div class="row mx-auto container-fluid">
      <?php include('server/get_glasses.php'); ?>
<?php while($row = $glasses_products->fetch_assoc()){ ?>
    <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" />
        <div class="start">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i> 
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single.php?product_id=" . $row['product_id']; ?>">
            <button class="buy-btn">Buy Now</button>
        </a>
    </div>
<?php } ?>
           
        </div>
    </section>

	<section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h3>Our Featured Products</h3>
            <hr>
            <p>Here you can check out our watches</p>
        </div>
        <div class="row mx-auto container-fluid">
      <?php include('server/get_watches.php'); ?>
<?php while($row = $watches_products->fetch_assoc()){ ?>
    <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>" />
        <div class="start">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i> 
        </div>
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single.php?product_id=" . $row['product_id']; ?>">
            <button class="buy-btn">Buy Now</button>
        </a>
    </div>
<?php } ?>
           
        </div>
    </section>

	
<?php include('layouts/footer.php'); ?>