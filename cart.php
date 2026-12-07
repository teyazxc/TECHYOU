<?php
session_start();
include("db.php");


// Logout
if(isset($_GET['logout'])){

    $_SESSION = [];
    session_destroy();

    header("Location: cart.php");
    exit();

}



// Add product to cart
if(isset($_GET['id'])){


    $id = (int)$_GET['id'];


    $result = mysqli_query($conn,
        "SELECT * FROM products WHERE product_id=$id"
    );


    if(mysqli_num_rows($result)>0){


        $product = mysqli_fetch_assoc($result);



        if(!isset($_SESSION['cart'])){

            $_SESSION['cart'] = [];

        }



        if(isset($_SESSION['cart'][$id])){


            $_SESSION['cart'][$id]['quantity']++;


        }else{


            $_SESSION['cart'][$id] = [

                "product_id" => $product['product_id'],
                "product_name" => $product['product_name'],
                "price" => $product['price'],
                "image" => $product['image'],
                "quantity" => 1

            ];

        }


    }


    header("Location: cart.php");
    exit();

}



// Remove product
if(isset($_GET['remove'])){


    unset($_SESSION['cart'][$_GET['remove']]);


    header("Location: cart.php");
    exit();

}



?>


<!DOCTYPE html>
<html lang="en">


<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>TECHYOU | Cart</title>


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
<a href="product.php">
Products
</a>
</li>


<li>
<a href="cart.php" class="active">
Cart
</a>
</li>



<?php


if(isset($_SESSION['user_id'])){


echo '

<li>
<a href="checkout.php">
Checkout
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





<!-- ================= CART ================= -->


<section class="cart">



<h2>

<i class="fa-solid fa-cart-shopping"></i>

Shopping Cart

</h2>





<div class="cart-container">





<div class="cart-box">



<?php


$grand = 0;



if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){



foreach($_SESSION['cart'] as $item){



$total = $item['price'] * $item['quantity'];

$grand += $total;



?>



<div class="cart-item">



<img src="images/<?php echo $item['image']; ?>">





<div class="cart-details">


<h3>

<?php echo $item['product_name']; ?>

</h3>


<p class="cart-price">

₱<?php echo number_format($item['price'],2); ?>

</p>



<p>

Quantity:
<?php echo $item['quantity']; ?>

</p>



</div>





<div class="cart-total">


<h4>

₱<?php echo number_format($total,2); ?>

</h4>



<a 
href="cart.php?remove=<?php echo $item['product_id']; ?>"
class="remove-btn">


<i class="fa-solid fa-trash"></i>

Remove


</a>



</div>



</div>



<?php


}



}else{


?>



<div class="empty-cart">


<i class="fa-solid fa-cart-shopping"></i>


<h3>

Your cart is empty

</h3>


<p>

Add products and start shopping!

</p>


<a href="product.php" class="btn">

Continue Shopping

</a>


</div>



<?php


}


?>



</div>







<!-- SUMMARY -->


<div class="summary">



<h3>

Order Summary

</h3>




<div class="summary-row">


<span>
Subtotal
</span>


<strong>

₱<?php echo number_format($grand,2); ?>

</strong>


</div>





<div class="summary-row">


<span>
Shipping
</span>


<strong>

₱15.00

</strong>


</div>





<hr>





<div class="summary-total">


Grand Total

<br>


₱<?php echo number_format($grand + 15,2); ?>


</div>






<?php

if($grand > 0){

?>


<a href="checkout.php" class="btn checkout-btn">

Proceed to Checkout

</a>



<?php

}

?>




</div>




</div>



</section>





<footer>

<p align="center">

© 2026 TECHYOU | All Rights Reserved

</p>

</footer>



</body>

</html>