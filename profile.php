<?php
session_start();
include("db.php");


// Check login
if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();

}


$user_id = $_SESSION['user_id'];


// Get user data first
$result = mysqli_query($conn,
"SELECT * FROM users WHERE user_id='$user_id'");


$user = mysqli_fetch_assoc($result);




// UPDATE PROFILE

if(isset($_POST['update'])){


    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);

    $age = mysqli_real_escape_string($conn,$_POST['age']);

    $location = mysqli_real_escape_string($conn,$_POST['location']);

    $email = mysqli_real_escape_string($conn,$_POST['email']);

    $phone = mysqli_real_escape_string($conn,$_POST['phone']);



    $photo = $user['profile_photo'];



    // Upload photo

    if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['name']!=""){



        $filename = $_FILES['profile_photo']['name'];

        $temp = $_FILES['profile_photo']['tmp_name'];



        $extension = pathinfo($filename,PATHINFO_EXTENSION);



        $photo = "user_".$user_id.".".$extension;



        move_uploaded_file(
            $temp,
            "profile_images/".$photo
        );

    }




    mysqli_query($conn,"

    UPDATE users SET

    full_name='$fullname',

    age='$age',

    location='$location',

    email='$email',

    phone='$phone',

    profile_photo='$photo'


    WHERE user_id='$user_id'

    ");



    $_SESSION['full_name']=$fullname;


    echo "

    <script>

    alert('Profile Updated Successfully!');

    window.location='profile.php';

    </script>

    ";

    exit();

}




// Refresh data

$result = mysqli_query($conn,
"SELECT * FROM users WHERE user_id='$user_id'");


$user=mysqli_fetch_assoc($result);


?>



<!DOCTYPE html>

<html lang="en">


<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>TECHYOU | Profile</title>


<link rel="stylesheet" href="style.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">



<style>


.profile-container{


max-width:700px;

margin:50px auto;

background:white;

padding:40px;

border-radius:15px;

box-shadow:0 8px 20px rgba(0,0,0,.1);

}



.profile-container h2{


text-align:center;

margin-bottom:30px;

}



.profile-image{


width:130px;

height:130px;

border-radius:50%;

object-fit:cover;

display:block;

margin:0 auto 20px;

border:4px solid #2563eb;

}



.profile-container input{


width:100%;

padding:14px;

margin-bottom:18px;

border:1px solid #ccc;

border-radius:8px;

}



.profile-container button{


width:100%;

padding:15px;

background:#2563eb;

color:white;

border:none;

border-radius:8px;

font-size:16px;

cursor:pointer;


}



.profile-container button:hover{


background:#1d4ed8;


}



</style>


</head>



<body>




<!-- NAVBAR -->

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
<a href="cart.php">
Cart
</a>
</li>


<li>
<a href="checkout.php">
Checkout
</a>
</li>


</ul>




<div class="profile-menu">


<div class="profile-circle">

<i class="fa-solid fa-user"></i>

</div>



<div class="profile-dropdown">


<h3>
<?php echo $user['full_name']; ?>
</h3>


<p>
<?php echo $user['email']; ?>
</p>


<a href="profile.php" class="profile-btn">
View Profile
</a>


<a href="index.php?logout=1" class="logout-btn">
Logout
</a>


</div>


</div>



</nav>





<!-- PROFILE -->

<div class="profile-container">



<h2>

<i class="fa-solid fa-user"></i>

My Profile

</h2>



<img 
src="profile_images/<?php echo $user['profile_photo']; ?>"
class="profile-image">





<form method="POST" enctype="multipart/form-data">



<label>
Profile Photo
</label>


<input 
type="file"
name="profile_photo"
accept="image/*">





<label>
Full Name
</label>


<input 
type="text"
name="fullname"
value="<?php echo $user['full_name']; ?>"
required>





<label>
Age
</label>


<input 
type="number"
name="age"
value="<?php echo $user['age']; ?>">





<label>
Location
</label>


<input 
type="text"
name="location"
value="<?php echo $user['location']; ?>">





<label>
Email
</label>


<input 
type="email"
name="email"
value="<?php echo $user['email']; ?>"
required>





<label>
Phone Number
</label>


<input 
type="text"
name="phone"
value="<?php echo $user['phone']; ?>">





<button type="submit" name="update">


<i class="fa-solid fa-floppy-disk"></i>

Update Profile


</button>



</form>



</div>



</body>

</html>