<?php
session_start();
include("db.php");


// Logout
if(isset($_GET['logout'])){

    $_SESSION = [];
    session_destroy();

    header("Location: product.php");
    exit();

}


// Get products
$products = mysqli_query($conn, 
    "SELECT * FROM products ORDER BY product_name ASC"
);

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TECHYOU | Products</title>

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
<a href="index.php">
Home
</a>
</li>


<li>
<a href="product.php" class="active">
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
<a href="product.php?logout=1">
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





<!-- ================= PRODUCTS ================= -->


<section class="products">


<h2>
Our Products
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

<strong>Category:</strong>

<?php echo $row['category']; ?>

</p>



<p>

<?php echo $row['description']; ?>

</p>



<h4>

₱<?php echo number_format($row['price'],2); ?>

</h4>



<p>

Stock: <?php echo $row['stock']; ?>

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


echo "<h2>No Products Available.</h2>";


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