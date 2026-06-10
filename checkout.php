<?php

session_start();

if(!empty($_SESSION['cart']) && isset($_POST['checkout'])){


}else{

    header('location:productlist.php');
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout </title>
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
            <h2>Checkout</h2>
            <form id="checkout-form" method="POST" action="server/place_order.php">
                <input type="text" name="name" placeholder="Name" required>
                <input type="tel" name="phone" placeholder="Phone" required>
                <input type="email" name="email" placeholder="Email" required>  
                <input type="text" name="city" placeholder="City" required>
                <input type="text" name="address" placeholder="Address" required>

                <p style="margin-left:640px;">Total amount: Rs <?php echo $_SESSION['total'];?></p>
                <button type="submit"name="place_order" >Proceed to pay</button>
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
