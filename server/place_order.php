<?php
session_start();

include('connection.php');

// Place the order
if(isset($_POST['place_order'])){

    // Get order details from POST 
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $order_cost = $_SESSION['total'];
    $order_status = "Not payed";
    $user_id = $_SESSION['user_id'];    
    $order_date = date('Y-m-d');


    $stmt = $conn->prepare("INSERT INTO orders (order_cost,order_status,user_id,user_phone,user_city,user_address,order_date) VALUES (?,?,?,?,?,?,?); ");


    $stmt->bind_param('isiisss', $order_cost, $order_status, $user_id, $phone, $city, $address, $order_date);

   
    $stmt->execute();

   
    $order_id = $stmt->insert_id;

    // Loop product into the cart 
    foreach($_SESSION['cart'] as $key => $value){

        $product = $_SESSION['cart'][$key];

        // Get product details from the cart
        $product_id = $product['product_id'];
        $product_name = $product['product_name'];
        $product_image = $product['product_image'];
        $product_price = $product['product_price'];

        // Enter SQL statement  into the database
        $stmt1 = $conn->prepare("INSERT INTO order_items (order_id,product_id,product_name,product_image,product_price,user_id,order_date) VALUES (?,?,?,?,?,?,?)" );


        $stmt1->bind_param('iissiis', $order_id, $product_id, $product_name, $product_image, $product_price, $user_id, $order_date);
        

        $stmt1->execute();
    }

    // Send to payments page with success message
    header('location:../payments.php?order_status=Order placed successfully');
}
?>
