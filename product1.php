<?php
include('server/connection.php');

if(isset($_GET['product_id'])){

    $product_id = $_GET['product_id'];
    // Prepare statement to get product details from the database
    $stmt = $conn -> prepare ("SELECT * FROM products WHERE product_id = ? ");
    $stmt->bind_param("i", $product_id);

    $stmt->execute();
    $product = $stmt->get_result();

} else {
    // fPWARD to home page 
    header('location: Home.php');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product 1</title>
    <link rel="stylesheet" href="productdesc.css">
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
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="icons">
                    <ul>
                        <li><a href="cart.php"><ion-icon name="cart"></ion-icon></a></li>
                        <li><a href="login.php"><ion-icon name="person"></ion-icon></a></li>
                        <li><a href="account.php"><ion-icon name="person-circle-sharp"></ion-icon></a></li>
                    </ul>
                </div>
            </nav>
        </header>
    </div>

    <!-- Display product details -->
    <?php while ($row = $product->fetch_assoc()) { ?>
        <div class="image" style="margin-left: 60px;">
            <img src="Products/<?php echo $row['product_image'] ?>">
        </div>
        <div class="product-card">
            <h1 style="margin-left: 90px;"><?php echo $row['product_name']; ?></h1>
            <p><?php echo $row['product_description']; ?></p>

            <!-- Single product page form to add product to cart -->
            <form method="POST" action="cart.php">
                <input type="hidden" name="product_id" value="<?php echo $row['product_id'] ?>"/>
                <input type="hidden" name="product_image" value="<?php echo $row['product_image'] ?>"/>
                <input type="hidden" name="product_name" value="<?php echo $row['product_name'] ?>"/>
                <input type="hidden" name="product_price" value="<?php echo $row['product_price'] ?>"/>

                <!-- Display product price -->
                <p class="price">Rs <?php echo $row['product_price']; ?></p>
                <button class="add-to-cart" type="submit" name="add_to_cart">Add to Cart</button>
                <p class="availability">In Stock </p>
            </div> 
        </form>
    <?php } ?>


    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>
