<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="product.css">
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
                <!-- Icons for cart, login, and account -->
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

    <div class="container">
        <h3 class="title">Products</h3>

        <div class="products-container">
    
            <!-- Include PHP script to fetch products -->
            <?php include('server/get_featured_products.php') ?>
            <?php while ($row = $featured_products->fetch_assoc()) { ?>

                <div class="product" data-name="p-1">
                    <!-- Link to product details page -->
                    <a href="product1.php?product_id=<?php echo $row['product_id'];?>" style="text-decoration: none;">
                        <!-- Display product -->
                        <img src="Products/<?php echo $row['product_image'] ?>" alt="<?php echo $row['product_name'] ?>">
                        <h3><?php echo $row['product_name'] ?></h3>
                        <div class="price"><?php echo $row['product_price'] ?></div>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>


    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>
