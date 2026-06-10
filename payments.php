<?php

session_start();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments </title>
    <link rel="stylesheet" type="text/css" href="checkout.css">
</head>
<body>
    <div class="hero-img5">
        <header class="header">
            <nav>
                <a href="Home.php" class="logo">DroneX</a>
                <div class="links">
                    <ul>
                        <li><a href="aboutus.php">About us</a></li>
                        <li><a href="productlist.php">Products</a></li>
                        <li><a href="contact.php">Contact us</a></li>
                    </ul>
                </div>
                <div class="icons">
                    <ul>
                        <li><a href="cart.php"><ion-icon name="cart"></ion-icon></a></li>
                        <li><a href="Login.php"><ion-icon name="person"></ion-icon></a></li>
                        <li><a href="account.php"><ion-icon name="person-circle-sharp"></ion-icon></a></li>
                    </ul>
                </div>
            </nav>
        </header>
    
        <div class="checkout-form" style="margin-top: 200px;">
            <h1>Payment</h1>
<!--Get total and order status-->
            <p><?php echo $_GET['order_status'];?></p>
            <p style="font-size:24px;">Total to be paid: Rs <?php echo $_SESSION['total'];?>.00 </p>

            <form action="Gateway.php" method="post">
                <input class="btn" type="submit" value="Pay Now"/>
            </form> 

        </div>

    <footer>
        <div class="footerContainer">
            <div class="socialIcons">
                <a href="Contact.php"><ion-icon name="call"></ion-icon></a>
                <a href="Contact.php"><ion-icon name="mail"></ion-icon></a>
                <a href="https://www.instagram.com/"><ion-icon name="logo-instagram"></ion-icon></a>
                <a href="https://twitter.com/"><ion-icon name="logo-twitter"></ion-icon></a>
            </div>
            <div class="footerNav">
                <ul>
                    <li><a href="aboutus.php">About Us</a></li>
                    <li><a href="Contact.php">Contact Us</a></li>
                    <li><a href="Terms&Conditions.php">Terms & Conditions</a></li>
                    <li><a href="Privacy.php">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="footerBottom">
            <p>Copyright 2024 Designed and published by DroneX</p>
        </div>
    </footer>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
