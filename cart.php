<?php

session_start();

// Define the function outside of any conditionals so it's always available
function calculateTotalCart(){
    $total = 0;
    foreach($_SESSION['cart'] as $key => $value){
       $product = $_SESSION['cart'][$key];
       $price = $product['product_price'];
       $total = $total + $price;
    }
    $_SESSION['total'] = $total; // Removed the extra space in 'total'
}

if(isset($_POST['add_to_cart'])) {
    if(isset($_SESSION['cart'])) {
        $products_array_ids = array_column($_SESSION['cart'], "product_id");
        if(!in_array($_POST['product_id'], $products_array_ids)) {
            $product_id = $_POST['product_id'];


            $product_array = array(
                'product_id' => $_POST['product_id'],
                'product_name' => $_POST['product_name'],
                'product_price' => $_POST['product_price'],
                'product_image' => $_POST['product_image']
            );

            $_SESSION['cart'][$product_id] = $product_array;
        } 


    } else {
        $product_id = $_POST['product_id'];
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_POST['product_image'];
        $product_array = array(
            'product_id' => $product_id,
            'product_name' => $product_name,
            'product_price' => $product_price,
            'product_image' => $product_image
        );

        $_SESSION['cart'][$product_id] = $product_array;
    }

    
    calculateTotalCart();


} else if(isset($_POST['remove_product'])) {
    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    
    calculateTotalCart(); // Calculate Total
}

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Cart</title>
    <link rel="stylesheet" type="text/css" href="cart.css">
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
    <body>
        <div class="cart-container">
            <?php if (isset($_SESSION['cart'])) { ?>
                <?php foreach($_SESSION['cart'] as $key => $value) { ?>
                <div class="product-item">
                    <img src="Products/<?php echo $value['product_image']?>" alt="Basic drone" class="product-image">
                    <div class="product-details">
                        <p><?php echo $value['product_name']?></p>
                    </div>
                    <p class="product-price">Rs <?php echo $value['product_price']?></p>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?php echo $value['product_id'];?>"/>
                        <input type="submit" name="remove_product" class="remove-btn" value="remove">
                    </form>
                </div>
                <?php } ?>
                <div class="cart-total">
                    <table>
                        <tr>
                            <td>Total</td>
                            <td>Rs <?php echo isset($_SESSION['total']) ? $_SESSION['total'] : 0; ?>.00</td>
                        </tr>
                    </table>
                </div>

                <div class="checkout-container">
                    <form method="POST" action="checkout.php">
                        <button  input class="checkout-button" type="submit" name="checkout" >Proceed to pay</button>
                    </form>
                
            <?php }?>
        </div>
    </body>
</html>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
