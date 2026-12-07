<?php
session_start();
include("db.php");


// Logout
if(isset($_GET['logout'])){

    $_SESSION = [];
    session_destroy();

    header("Location: index.php");
    exit();

}


// Get 4 featured products
$products = mysqli_query($conn, "SELECT * FROM products LIMIT 4");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TECHYOU | Home</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>


<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar">


<div class="logo">

<h2>TECH<span>YOU</span></h2>

</div>



<ul class="nav-links">


<li>
<a href="index.php" class="active">
Home
</a>
</li>


<li>
<a href="product.php">
Products
</a>
</li>


<li>
<a href="cart.php">
Cart
</a>
</li>



<?php


if(isset($_SESSION['user_id'])){


echo '

<li>
<a href="profile.php">
Profile
</a>
</li>


<li>
<a href="checkout.php">
Checkout
</a>
</li>


<li>
<a href="index.php?logout=1">
Logout ('.$_SESSION['full_name'].')
</a>
</li>

';



}else{


echo '

<li>
<a href="login.php">
Login
</a>
</li>


<li>
<a href="register.php">
Register
</a>
</li>

';


}


?>


</ul>



<div class="nav-icons">


<a href="cart.php">

<i class="fa-solid fa-cart-shopping"></i>

</a>


</div>



</nav>





<!-- ================= HERO ================= -->


<section class="hero">


<div class="hero-text">


<h1>
Discover Amazing 
<span>Technology</span>
</h1>


<p>

Shop smartphones, laptops, gaming accessories,
chargers and more with the best deals.

</p>



<a href="product.php" class="btn">

Shop Now

</a>


</div>



<div class="hero-image">


<img src="logo.jpg" alt="Hero">


</div>


</section>





<!-- ================= FEATURED PRODUCTS ================= -->


<section class="products">


<h2>
Featured Products
</h2>



<div class="product-grid">



<?php


if(mysqli_num_rows($products)>0){


while($row=mysqli_fetch_assoc($products)){


?>


<div class="product-card">


<img 
src="images/<?php echo $row['image']; ?>"
alt="<?php echo $row['product_name']; ?>">



<h3>

<?php echo $row['product_name']; ?>

</h3>



<p>

₱<?php echo number_format($row['price'],2); ?>

</p>



<a 
href="cart.php?id=<?php echo $row['product_id']; ?>"
class="btn">

Add to Cart

</a>



</div>


<?php


}


}else{


echo "<h3>No Products Available.</h3>";


}


?>


</div>


</section>





<!-- ================= FOOTER ================= -->


<footer>


<p align="center">

© 2026 TECHYOU | All Rights Reserved

</p>


</footer>



</body>

</html>