<?php
session_start();

if(!isset($_SESSION['logged_in'])){
    header('Location: login.php');  
}


if(isset($_GET['logout'])){
    if(isset($_SESSION['logged_in'])){
        unset($_SESSION['logged_in']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        header('location: login.php');

    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroneShop - Account</title>
    <link rel="stylesheet" href="account.css">
</head>
<body>

<header class="header">
        <nav>
            <a href="Home.php" class="logo">DroneX</a>
            <div class="links">
                <ul>
                    <li><a href="aboutus.php">About us</a></li>
                    <li><a href="productlist.php">Products</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="icons">
                <ul>
                    <li><a href="Cart.php"><ion-icon name="cart"></ion-icon></a></li>
                    <li><a href="login.php"><ion-icon name="person"></ion-icon></a></li>
                    <li><a href="account.php"><ion-icon name="person-circle-sharp"></ion-icon></a></li>
                </ul>
            </div>
        </nav>
    </header>


    <div class="account-page">
            <h1 style="margin-left:300px;">Account Information</h1>

        <main class="main-content">
            <section class="content">
                <h2>Your Account: </h2>
                <div class="details-group">
                    <label>Username:</label>
                    <p><?php echo $_SESSION['user_name'] ?></p>
                </div>
                <div class="details-group">
                    <label>Email:</label>
                    <p><?php echo $_SESSION['user_email'] ?></p>


                    <a href="account.php?logout=1" style="margin-left:800px;">Log out</a>
                </div>  
                </div>
                
            </section>
        </main>
    </div>
    
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
