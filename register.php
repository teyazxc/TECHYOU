<?php
session_start();
include("db.php");

if(isset($_POST['register'])){

    // Get form data
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $age = $_POST['age'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];


    // Check password match
    if($password != $confirm){

        $error = "Passwords do not match.";

    }else{

        // Check existing email
        $check = mysqli_query($conn, 
            "SELECT * FROM users WHERE email='$email'"
        );


        if(mysqli_num_rows($check) > 0){

            $error = "Email already exists.";

        }else{

            // Encrypt password
            $hash = password_hash($password, PASSWORD_DEFAULT);


            // Insert user data
            $insert = mysqli_query($conn,"
                INSERT INTO users
                (full_name, age, location, email, phone, password)
                VALUES
                ('$fullname','$age','$location','$email','$phone','$hash')
            ");


            if($insert){

                echo "
                <script>
                alert('Registration Successful!');
                window.location='login.php';
                </script>
                ";

                exit();

            }else{

                $error = "Registration Failed: " . mysqli_error($conn);

            }

        }

    }

}

?>


<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>TECHYOU | Register</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>


<body>


<div class="auth-container">

<div class="auth-box">


<h2>Create Account</h2>


<?php

if(isset($error)){
    echo "<p style='color:red'>$error</p>";
}

?>


<form method="POST">


<input 
type="text" 
name="fullname" 
placeholder="Full Name"
required>


<input 
type="number" 
name="age" 
placeholder="Age"
min="1"
max="120"
required>


<input 
type="text" 
name="location" 
placeholder="Location"
required>


<input 
type="email" 
name="email" 
placeholder="Email Address"
required>


<input 
type="text" 
name="phone" 
placeholder="Phone Number"
required>


<input 
type="password" 
name="password" 
placeholder="Password"
required>


<input 
type="password" 
name="confirm" 
placeholder="Confirm Password"
required>



<button 
type="submit" 
name="register">

Register

</button>


<p>

Already have an account?

<a href="login.php">
Login
</a>

</p>


</form>


</div>

</div>


</body>

</html>