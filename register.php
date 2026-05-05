<?php include("db.php"); ?>

<?php

if(isset($_POST['submit'])){

$username=$_POST['username'];
$email=$_POST['email'];
$password=$_POST['password'];

$conn->query(
"INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')"
);

echo "<script>alert('Registration Successful');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link rel="stylesheet" href="style.css">

<script src="script.js"></script>

</head>

<body>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="products.php">Products</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
</nav>

<h1>Create Account</h1>

<form method="POST" onsubmit="return validateForm();">

<label>Username</label>
<input type="text" id="username" name="username" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit" name="submit">
Register
</button>

</form>

</body>
</html>