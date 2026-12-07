<?php
session_start();
include("db.php");


// LOGOUT
if(isset($_GET['logout'])){

    $_SESSION = [];
    session_destroy();

    echo "
    <script>
    alert('Logout Successful!');
    window.location='login.php';
    </script>
    ";

    exit();

}



// LOGIN
if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];


    $query = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'"
    );


    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);


        if(password_verify($password,$user['password'])){


            // CREATE SESSION
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['age'] = $user['age'];
            $_SESSION['location'] = $user['location'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['phone'] = $user['phone'];



            echo "
            <script>
            alert('Login Successful!');
            window.location='index.php';
            </script>
            ";

            exit();



        }else{

            $error = "Incorrect Password.";

        }



    }else{

        $error = "Email not found.";

    }

}

?>


<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>TECHYOU | Login</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>


<body>


<div class="auth-container">

<div class="auth-box">


<h2>Login</h2>


<?php

if(isset($error)){
    echo "<p style='color:red'>$error</p>";
}

?>


<form method="POST">


<input 
type="email"
name="email"
placeholder="Email Address"
required>


<input
type="password"
name="password"
placeholder="Password"
required>


<button 
type="submit"
name="login">

Login

</button>


<p>
Don't have an account?

<a href="register.php">
Register
</a>

</p>


</form>


</div>

</div>


</body>

</html>