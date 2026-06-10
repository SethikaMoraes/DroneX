<?php
session_start();
include('server/connection.php'); 

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pw = $_POST['pw'];
    $confirmpw = $_POST['confirmpw']; 

    // Check if passwords match
    if($pw !== $confirmpw){
        header('location:SignUp.php?error=Your passwords do not match');
        exit();
    }

    // Check password length.
    if(strlen($pw) < 4){
        header('location:SignUp.php?error=Password must contain at least 4 characters');
        exit();
    }

    // Check if email already exists.
    $stmt1 = $conn->prepare("SELECT count(*) FROM users WHERE user_email=?");
    $stmt1->bind_param('s', $email);
    $stmt1->execute();
    $stmt1->bind_result($num_rows);
    $stmt1->store_result();
    $stmt1->fetch();

    if($num_rows != 0){
        header('location:SignUp.php?error=User with this email already exists');
        exit();
    }

    // Insert new user.
    $hashed_pw = password_hash($pw, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users(user_name, user_email, user_password) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $email, $hashed_pw);

    if($stmt->execute()){
        $user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $name;
        $_SESSION['logged_in'] = true;

        header('location:Login.php?register=Account created, Please login');
        exit();
    } else {
        header('location:SignUp.php?error=Account creation failed');
        exit();
    }
}
?>



<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sign up</title>
    <link rel="stylesheet" type="text/css" href="Lstyle.css">
    <link href="'https://fonts.googleapis.com/css2?family=Madimi+One&display=swap'">
</head>
<body>
<header class="header">


<nav>
    <a href="Home.php" class="logo">DroneX</a>
    <div class="links">
        <ul>
            <li><a href="aboutus.php">About us</a></li>
            <li><a href="productlist.php">Products</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </div>

    <div class="icons">
        <ul>
        <li><a href="Cart.php"><ion-icon name="cart"></ion-icon></a></li>
        <li><a href="Login.php"><ion-icon name="person"></ion-icon></a></li>
        <li><a href="account.php"><ion-icon name="person-circle-sharp"></ion-icon></a></li>
        </ul>
    </div>
</nav>
</header>
    <div class="hero-img5">
        <div class="signup-box">

            <h1>Sign Up</h1>

            <form method="POST" action="SignUp.php">
                <p style="color:red;" ><?php if(isset($_GET['error'])){ echo $_GET['error']; }?></p>

                <label for="name"><b>User Name</b></label>
                <input type="text" name="name" required>

                <label for="email"><b>Email</b></label>
                <input type="text" name="email" required>

                <label for="pw"><b>Password</b></label>
                <input type="password" name="pw" required>

                <label for="confirmpw"><b>Confirm Password</b></label>
                <input type="password" name="confirmpw" required>

                <input type="submit" class="btn" name="register" value="Sign Up">

            </form>
            <p>By creating an account you agree to our <a href="Terms&Conditions.php" style="color:blue">Terms & Conditions</a> and <a
                    href="Privacy.php" style="color: blue">Privacy Policy</a> </p>
        </div>
        <p class="Acc">Already have an account? <a href="Login.php">Log in</a></p>
    </div>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
