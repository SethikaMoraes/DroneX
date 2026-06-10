<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="gateway.css">
</head>
<body>


    <div class="payment-container">
        <h1>Payment Information</h1>
        <form action="/submit_payment" method="POST">
            <div class="form-group">
                <label for="cardholder-name">Cardholder Name <ion-icon name="person-outline" style="margin-left:440px;"></ion-icon></label>
                <input type="text" id="cardholder-name" name="cardholder-name" required>
            </div>
            <div class="form-group">
                <label for="card-number">Card Number  <ion-icon name="card-outline" style="margin-left:470px;"></ion-icon></label>
                <input type="text" id="card-number" name="card-number" maxlength="16" required>
                
            </div>
            <div class="form-group">
                <label for="expiry-date">Expiry Date<ion-icon name="calendar-outline" style="margin-left:480px;"></ion-icon></label>
                <input type="text" id="expiry-date" name="expiry-date" placeholder="MM/YY" required>
            </div>
            <div class="form-group">
                <label for="cvv">CVV <ion-icon name="key-outline" style="margin-left:530px;"></ion-icon></label>
                <input type="text" id="cvv" name="cvv" maxlength="3" required>
            </div>
            <button type="submit" class="submit-button">Submit Payment</button>
        </form>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
