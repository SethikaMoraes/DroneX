<?php 

session_start();

// Check if user is not logged in
if(!isset($_SESSION['logged_in'])){
	if (isset($_POST["login"])) {
		include('server/connection.php');

		// Get email and password 
		$email = $_POST["email"];
		$password = $_POST["pw"];

		// Query to find the user by email
		$sql = "SELECT * FROM users WHERE user_email = '$email'";

		$result = mysqli_query($conn, $sql);

		if (mysqli_num_rows($result) > 0) {
			$row = mysqli_fetch_assoc($result);
			$hashed_password = $row['user_password'];

			// Verify the password
			if (password_verify($password, $hashed_password)) {



				// Check login
				$_SESSION["user_id"] = $row['user_id'];
				$_SESSION["user_name"] = $row['user_name'];
				$_SESSION["user_email"] = $email;
				$_SESSION['logged_in'] = true;
				
				header('Location:account.php');
			} else {
				// Alert users
				echo '<script>alert("Invalid password!");</script>';
				echo '<script>window.location="Login.php";</script>';
			}
		} else {

			echo '<script>alert("No user found with this email!");</script>';
			echo '<script>window.location="Login.php";</script>';
		}
	}
}

?>

<!doctype html>
<html>

<head>
	<meta charset="utf-8">
	<title>Sign in</title>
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

<div class="signin-box">
	<form method="POST" action="Login.php">
		<h1>Sign in</h1>

		<lable for="email"><b>Email</b></lable>
		<input type="text" name="email" required>

		<lable for="pw"><b>Password</b></lable>
		<input type="password" name="pw" required>

		<input type="submit" name="login" value="Sign in">
	</form>
	<div class="rem">
		<label><input type="checkbox">Remember me</label>
	</div>
	<p class="lost"><a href="#">Forgot Password</a></p>
</div>
<p class="newacc">Doesn't have an account? <a href="SignUp.php">Sign up</a></p>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>
