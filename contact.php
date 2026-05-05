<?php include("db.php"); ?>

<?php

if(isset($_POST['submit'])){

$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

$conn->query(
"INSERT INTO contact_messages(name,email,message)
VALUES('$name','$email','$message')"
);

echo "<script>alert('Message Sent Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact</title>
<link rel="stylesheet" href="style.css">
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

<h1>Contact Us</h1>

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Message</label>
<textarea name="message" required></textarea>

<button type="submit" name="submit">
Send Message
</button>

</form>

</body>
</html>