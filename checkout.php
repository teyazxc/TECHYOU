<?php
session_start();
include("db.php");

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit();
}

$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$shipping = 15;
$grandTotal = $total + $shipping;

if (isset($_POST['place_order'])) {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment = mysqli_real_escape_string($conn, $_POST['payment']);

    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

    mysqli_query($conn,"
        INSERT INTO orders
        (user_id, fullname, email, phone, address, payment_method, total)
        VALUES
        ('$user_id','$fullname','$email','$phone','$address','$payment','$grandTotal')
    ");

    $order_id = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $item){

        $pid = $item['product_id'];
        $qty = $item['quantity'];
        $price = $item['price'];

        mysqli_query($conn,"
            INSERT INTO order_items
            (order_id,product_id,quantity,price)
            VALUES
            ('$order_id','$pid','$qty','$price')
        ");

    }

    unset($_SESSION['cart']);

    echo "<script>
    alert('Order placed successfully!');
    window.location='index.php';
    </script>";

    exit();

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>TECHYOU | Checkout</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<nav class="navbar">

<div class="logo">

<h2>TECH<span>YOU</span></h2>

</div>

<ul class="nav-links">

<li><a href="index.php">Home</a></li>

<li><a href="product.php">Products</a></li>

<li><a href="cart.php">Cart</a></li>

<li><a href="checkout.php" class="active">Checkout</a></li>

</ul>

</nav>

<section class="checkout">

<h2>Checkout</h2>

<div class="checkout-container">

<div class="checkout-form">

<form method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

<textarea
name="address"
placeholder="Complete Address"
required></textarea>

<select name="payment">

<option>Cash on Delivery</option>

<option>GCash</option>

<option>Credit Card</option>

<option>Debit Card</option>

</select>

<button
type="submit"
name="place_order"
class="btn">

Place Order

</button>

</form>

</div>

<div class="order-summary">

<h3>Your Order</h3>

<?php

foreach($_SESSION['cart'] as $item){

?>

<div class="summary-item">

<p>

<?php echo $item['product_name']; ?>

x

<?php echo $item['quantity']; ?>

</p>

<span>

$<?php echo number_format($item['price']*$item['quantity'],2); ?>

</span>

</div>

<?php

}

?>

<hr>

<div class="summary-item">

<p>Subtotal</p>

<span>$<?php echo number_format($total,2); ?></span>

</div>

<div class="summary-item">

<p>Shipping</p>

<span>$15.00</span>

</div>

<hr>

<div class="summary-item total">

<p>Total</p>

<span>$<?php echo number_format($grandTotal,2); ?></span>

</div>

</div>

</div>

</section>

</body>

</html>